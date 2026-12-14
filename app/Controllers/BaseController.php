<?php

namespace App\Controllers;

use App\Libraries\PermissionManager;
use App\Models\SkpdModel;
use App\Models\SystemSettingModel;
use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $session;
    protected bool $isSuper = false;
    protected bool $isAdminBpkad = false;
    protected bool $isVerifikator = false;
    protected bool $isSkpdRole = false;
    protected bool $isKoordinator = false;
    protected bool $canVerify = false;
    protected ?int $userSkpdId = null;
    protected array $currentUser = [];

    /** @var list<int>|null null means unrestricted (superadmin/admin), array of IDs for koordinator/operator */
    protected ?array $allowedSkpdIds = null;

    protected int $activeYear = 2027;
    protected int $defaultFiscalYear = 2027;
    protected bool $fiscalYearLocked = false;
    /** @var list<int> */
    protected array $enabledFiscalYears = [2027];
    protected array $sysSettings = [];
    protected $helpers = ['url', 'form', 'payroll'];

    /**
     * @param CLIRequest|IncomingRequest $request
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->session       = service('session');
        $role                = (string) $this->session->get('role');
        $this->isSuper       = in_array($role, ['superadmin', 'admin'], true);
        $this->isAdminBpkad  = in_array($role, ['superadmin', 'admin'], true);
        $this->isVerifikator = ($role === 'verifikator');
        $this->isSkpdRole    = in_array($role, ['operator', 'koordinator'], true);
        $this->isKoordinator = ($role === 'koordinator');
        $this->canVerify     = in_array($role, ['superadmin', 'admin', 'verifikator', 'koordinator'], true);

        $inst = $this->session->get('institution');
        $this->userSkpdId = (! empty($inst) && is_numeric($inst)) ? (int) $inst : null;
        $this->currentUser = [
            'id'            => (int) $this->session->get('user_id'),
            'username'      => $this->session->get('username'),
            'nama_lengkap'  => $this->session->get('username'),
            'email'         => $this->session->get('email'),
            'role'          => $role,
            'institution'   => $this->userSkpdId,
            'nama_skpd'     => $this->session->get('nama_skpd'),
            'profile_photo' => $this->session->get('profile_photo'),
        ];

        if ($this->session->get('logged_in')) {
            if ($this->isSuper) {
                $this->allowedSkpdIds = null;
            } elseif ($this->isVerifikator) {
                UserModel::ensureVerifikatorSkpdSchema();
                $rawVerifSkpd = (string) ($this->session->get('verifikator_skpd_ids') ?? '');
                try {
                    $uid = (int) $this->session->get('user_id');
                    if ($uid > 0) {
                        $uRow = (new UserModel())->select('verifikator_skpd_ids')->find($uid);
                        if (is_array($uRow)) {
                            $rawVerifSkpd = (string) ($uRow['verifikator_skpd_ids'] ?? '');
                            $this->session->set('verifikator_skpd_ids', $rawVerifSkpd);
                        }
                    }
                } catch (\Throwable $e) {
                    // fallback to session value
                }
                $verifIds             = UserModel::parseSkpdIds($rawVerifSkpd);
                $this->allowedSkpdIds = empty($verifIds) ? null : $verifIds;
            } elseif ($this->isKoordinator && $this->userSkpdId) {
                $skpdModel            = new SkpdModel();
                $this->allowedSkpdIds = $skpdModel->getSubtreeIds($this->userSkpdId);
            } elseif ($this->userSkpdId) {
                $this->allowedSkpdIds = [$this->userSkpdId];
            } else {
                $this->allowedSkpdIds = [0];
            }

            try {
                $sysModel = new SystemSettingModel();
                $this->sysSettings = $sysModel->getMap();
            } catch (\Throwable $e) {
                $this->sysSettings = [];
            }
        }

        $cfgYear = (int) ($this->sysSettings['active_fiscal_year'] ?? 2027);
        $this->defaultFiscalYear = ($cfgYear >= 2020 && $cfgYear <= 2035) ? $cfgYear : 2027;

        // Parse daftar tahun anggaran yang diaktifkan (default: hanya tahun aktif atau 2027-2028 jika belum diatur)
        $rawEnabled = trim((string) ($this->sysSettings['enabled_fiscal_years'] ?? ''));
        $enabledList = [];
        if ($rawEnabled !== '') {
            foreach (explode(',', $rawEnabled) as $part) {
                $y = (int) trim($part);
                if ($y >= 2020 && $y <= 2035) {
                    $enabledList[$y] = $y;
                }
            }
        }
        if (empty($enabledList)) {
            $enabledList[$this->defaultFiscalYear] = $this->defaultFiscalYear;
        } else {
            // Pastikan Tahun Anggaran Aktif selalu termasuk dalam daftar aktif
            $enabledList[$this->defaultFiscalYear] = $this->defaultFiscalYear;
        }
        krsort($enabledList);
        $this->enabledFiscalYears = array_values($enabledList);

        $this->fiscalYearLocked = (($this->sysSettings['lock_fiscal_year_skpd'] ?? '0') === '1') && ! $this->isSuper;

        if ($this->fiscalYearLocked || count($this->enabledFiscalYears) === 1) {
            $this->activeYear = $this->defaultFiscalYear;
            if ($this->session->get('logged_in') && (int) $this->session->get('login_year') !== $this->defaultFiscalYear) {
                $this->session->set('login_year', $this->defaultFiscalYear);
            }
        } else {
            $sessYr = (int) ($this->session->get('login_year') ?: $this->defaultFiscalYear);
            $this->activeYear = in_array($sessYr, $this->enabledFiscalYears, true) ? $sessYr : $this->defaultFiscalYear;
            if ($this->session->get('logged_in') && $sessYr !== $this->activeYear) {
                $this->session->set('login_year', $this->activeYear);
            }
        }
    }

    protected function canAccessSkpd(int $skpdId): bool
    {
        if ($this->isSuper) {
            return true;
        }
        if ($this->isVerifikator && $this->allowedSkpdIds === null) {
            return true;
        }
        if ($this->allowedSkpdIds !== null) {
            return in_array($skpdId, $this->allowedSkpdIds, true);
        }
        return (int) $this->userSkpdId === $skpdId;
    }

    /**
     * Return dropdown SKPD list scoped to the logged-in user's authority.
     *
     * @return list<array<string, mixed>>
     */
    protected function getScopedSkpdDropdown(): array
    {
        $skpdModel = new SkpdModel();
        $all       = $skpdModel->getOrderedForDropdown();
        if ($this->isSuper || ($this->isVerifikator && $this->allowedSkpdIds === null)) {
            return $all;
        }
        if (($this->isKoordinator || $this->isVerifikator) && ! empty($this->allowedSkpdIds)) {
            return array_values(array_filter(
                $all,
                fn (array $s): bool => in_array((int) $s['id_skpd'], $this->allowedSkpdIds, true)
            ));
        }
        return [];
    }

    protected function can(string $action, string $menuKey): bool
    {
        return PermissionManager::can($action, $menuKey, (int) $this->session->get('user_id'), (string) $this->session->get('role'));
    }

    protected function canAccess(string $menuKey): bool
    {
        return PermissionManager::canAccessMenu($menuKey, (int) $this->session->get('user_id'), (string) $this->session->get('role'));
    }

    protected function render(string $view, array $data = []): string
    {
        $userId       = (int) $this->session->get('user_id');
        $role         = (string) $this->session->get('role');
        $pendingCount = 0;

        if ($role === 'superadmin') {
            $userModel    = new UserModel();
            $pendingCount = $userModel->countPending();
        }

        $userPerms = $userId ? PermissionManager::getUserPermissions($userId) : [];
        $canAccess = fn (string $key): bool => PermissionManager::canAccessMenu($key, $userId, $role);
        $canAction = fn (string $act, string $key): bool => PermissionManager::can($act, $key, $userId, $role);

        $shared = [
            'currentUser'     => [
                'id'            => $userId,
                'username'      => $this->session->get('username'),
                'email'         => $this->session->get('email'),
                'role'          => $role,
                'institution'   => $this->userSkpdId,
                'nama_skpd'     => $this->session->get('nama_skpd'),
                'profile_photo' => $this->session->get('profile_photo'),
            ],
            'isSuper'         => $this->isSuper,
            'isAdminBpkad'    => $this->isAdminBpkad,
            'isVerifikator'   => $this->isVerifikator,
            'isSkpdRole'      => $this->isSkpdRole,
            'isKoordinator'   => $this->isKoordinator,
            'canVerify'       => $canAction('verify', 'payment'),
            'canFilterSkpd'   => ($this->isSuper || $this->isVerifikator || $this->isKoordinator),
            'userSkpdId'      => $this->userSkpdId,
            'allowedSkpdIds'  => $this->allowedSkpdIds,
            'activeYear'         => $this->activeYear,
            'defaultFiscalYear'  => $this->defaultFiscalYear,
            'fiscalYearLocked'   => $this->fiscalYearLocked,
            'enabledFiscalYears' => $this->enabledFiscalYears,
            'sysSettings'        => $this->sysSettings,
            'pendingCount'    => $pendingCount,
            'userPermissions' => $userPerms,
            'canAccess'       => $canAccess,
            'canAction'       => $canAction,
        ];

        return view($view, array_merge($shared, $data));
    }
}
