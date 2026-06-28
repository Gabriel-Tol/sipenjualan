<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Shield.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    /**
     * --------------------------------------------------------------------
     * Default Group
     * --------------------------------------------------------------------
     * The group that a newly registered user is added to.
     */
    public string $defaultGroup = 'admin';

    /**
     * --------------------------------------------------------------------
     * Groups
     * --------------------------------------------------------------------
     * An associative array of the available groups in the system, where the keys
     * are the group names and the values are arrays of the group info.
     *
     * Whatever value you assign as the key will be used to refer to the group
     * when using functions such as:
     *      $user->addGroup('admin');
     *
     * @var array<string, array<string, string>>
     *
     * @see https://codeigniter4.github.io/shield/quick_start_guide/using_authorization/#change-available-groups for more info
     */
    public array $groups = [
        'admin' => [
            'title'       => 'Administrator',
            'description' => 'Full access to all features.',
        ],
        'pemilik' => [
            'title'       => 'Pemilik Toko',
            'description' => 'Read-only access with reports.',
        ],
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions
     * --------------------------------------------------------------------
     * The available permissions in the system.
     *
     * If a permission is not listed here it cannot be used.
     */
    public array $permissions = [
        'admin-access'    => 'Access admin dashboard',
        'barang-view'     => 'View barang',
        'barang-create'   => 'Create barang',
        'barang-edit'     => 'Edit barang',
        'barang-delete'   => 'Delete barang',
        'kategori-view'   => 'View kategori',
        'kategori-create' => 'Create kategori',
        'kategori-edit'   => 'Edit kategori',
        'kategori-delete' => 'Delete kategori',
        'pengguna-view'   => 'View users',
        'pengguna-create' => 'Create users',
        'pengguna-edit'   => 'Edit users',
        'laporan-view'    => 'View reports',
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions Matrix
     * --------------------------------------------------------------------
     * Maps permissions to groups.
     *
     * This defines group-level permissions.
     */
    public array $matrix = [
        'admin' => [
            'admin-access',
            'barang-view',
            'barang-create',
            'barang-edit',
            'barang-delete',
            'kategori-view',
            'kategori-create',
            'kategori-edit',
            'kategori-delete',
            'pengguna-view',
            'pengguna-create',
            'pengguna-edit',
            'laporan-view',
        ],
        'pemilik' => [
            'admin-access',
            'barang-view',
            'kategori-view',
            'pengguna-view',
            'laporan-view',
        ],
    ];
}
