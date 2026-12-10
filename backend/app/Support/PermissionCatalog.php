<?php

namespace App\Support;

class PermissionCatalog
{
    /**
     * @return array<string, array{label: string, module: string}>
     */
    public static function all(): array
    {
        return [
            'users.view' => ['label' => 'View normal users', 'module' => 'User Management'],
            'users.update' => ['label' => 'Edit normal user details', 'module' => 'User Management'],
            'management-accounts.view' => ['label' => 'View admin accounts', 'module' => 'Admin Management'],
            'management-accounts.create' => ['label' => 'Create admin accounts', 'module' => 'Admin Management'],
            'management-accounts.update' => ['label' => 'Edit admin accounts', 'module' => 'Admin Management'],
            'management-accounts.assign-roles' => ['label' => 'Assign roles to admin accounts', 'module' => 'Admin Management'],
            'roles.view' => ['label' => 'View roles', 'module' => 'Roles'],
            'roles.create' => ['label' => 'Create roles', 'module' => 'Roles'],
            'roles.update' => ['label' => 'Edit roles', 'module' => 'Roles'],
            'roles.delete' => ['label' => 'Delete roles', 'module' => 'Roles'],
            'roles.assign-permissions' => ['label' => 'Assign permissions to roles', 'module' => 'Roles'],
            'items.view' => ['label' => 'View items', 'module' => 'Items'],
            'items.create' => ['label' => 'Create items', 'module' => 'Items'],
            'items.update' => ['label' => 'Edit items', 'module' => 'Items'],
            'items.activate' => ['label' => 'Activate or deactivate items', 'module' => 'Items'],
            'orders.view' => ['label' => 'View orders', 'module' => 'Orders'],
            'orders.filter' => ['label' => 'Filter orders', 'module' => 'Orders'],
            'orders.approve-payment' => ['label' => 'Approve payments', 'module' => 'Orders'],
            'orders.reject-payment' => ['label' => 'Reject payments', 'module' => 'Orders'],
            'orders.update-status' => ['label' => 'Update order status', 'module' => 'Orders'],
            'payment-methods.view' => ['label' => 'View payment methods', 'module' => 'Payment Methods'],
            'payment-methods.create' => ['label' => 'Create payment methods', 'module' => 'Payment Methods'],
            'payment-methods.update' => ['label' => 'Edit payment methods', 'module' => 'Payment Methods'],
            'payment-methods.activate' => ['label' => 'Activate or deactivate payment methods', 'module' => 'Payment Methods'],
            'announcements.view' => ['label' => 'View announcements', 'module' => 'Announcements'],
            'announcements.create' => ['label' => 'Create announcements', 'module' => 'Announcements'],
            'announcements.update' => ['label' => 'Edit announcements', 'module' => 'Announcements'],
            'announcements.delete' => ['label' => 'Delete announcements', 'module' => 'Announcements'],
            'activities.view' => ['label' => 'View activities', 'module' => 'Activities'],
            'activities.create' => ['label' => 'Create activities', 'module' => 'Activities'],
            'activities.update' => ['label' => 'Edit activities', 'module' => 'Activities'],
            'activities.activate' => ['label' => 'Activate or deactivate activities', 'module' => 'Activities'],
            'activities.delete' => ['label' => 'Delete activities', 'module' => 'Activities'],
            'tot-grades.view' => ['label' => 'View ToT grades', 'module' => 'ToT'],
            'tot-grades.create' => ['label' => 'Create ToT grades', 'module' => 'ToT'],
            'tot-grades.update' => ['label' => 'Edit ToT grades', 'module' => 'ToT'],
            'tot-grades.publish' => ['label' => 'Publish or unpublish ToT grades', 'module' => 'ToT'],
            'tot-grades.delete' => ['label' => 'Delete ToT grades', 'module' => 'ToT'],
            'tot-grades.reorder' => ['label' => 'Reorder ToT grades', 'module' => 'ToT'],
            'tot-lessons.view' => ['label' => 'View ToT lessons', 'module' => 'ToT'],
            'tot-lessons.create' => ['label' => 'Create ToT lessons', 'module' => 'ToT'],
            'tot-lessons.update' => ['label' => 'Edit ToT lessons', 'module' => 'ToT'],
            'tot-lessons.publish' => ['label' => 'Publish or unpublish ToT lessons', 'module' => 'ToT'],
            'tot-lessons.delete' => ['label' => 'Delete ToT lessons', 'module' => 'ToT'],
            'tot-lessons.reorder' => ['label' => 'Reorder ToT lessons', 'module' => 'ToT'],
            'media-gallery.view' => ['label' => 'View photo gallery', 'module' => 'Media Gallery'],
            'media-gallery.create' => ['label' => 'Create photo albums', 'module' => 'Media Gallery'],
            'media-gallery.update' => ['label' => 'Edit photo albums', 'module' => 'Media Gallery'],
            'media-gallery.publish' => ['label' => 'Publish photo albums', 'module' => 'Media Gallery'],
            'media-gallery.reorder' => ['label' => 'Reorder photo albums and photos', 'module' => 'Media Gallery'],
            'media-gallery.delete' => ['label' => 'Delete photo albums', 'module' => 'Media Gallery'],
            'media-magazines.view' => ['label' => 'View magazines', 'module' => 'Magazines'],
            'media-magazines.create' => ['label' => 'Create magazine issues', 'module' => 'Magazines'],
            'media-magazines.update' => ['label' => 'Edit magazine issues', 'module' => 'Magazines'],
            'media-magazines.publish' => ['label' => 'Publish magazine issues', 'module' => 'Magazines'],
            'media-magazines.reorder' => ['label' => 'Reorder magazine issues', 'module' => 'Magazines'],
            'media-magazines.delete' => ['label' => 'Delete magazine issues', 'module' => 'Magazines'],
            'media-classes.view' => ['label' => 'View song classes', 'module' => 'Song Classes'],
            'media-classes.create' => ['label' => 'Create song classes', 'module' => 'Song Classes'],
            'media-classes.update' => ['label' => 'Edit song classes', 'module' => 'Song Classes'],
            'media-classes.activate' => ['label' => 'Activate or deactivate song classes', 'module' => 'Song Classes'],
            'media-classes.reorder' => ['label' => 'Reorder song classes', 'module' => 'Song Classes'],
            'media-classes.delete' => ['label' => 'Delete song classes', 'module' => 'Song Classes'],
            'media-grade-songs.view' => ['label' => 'View songs by class', 'module' => 'Songs by Grade'],
            'media-grade-songs.create' => ['label' => 'Create songs by class', 'module' => 'Songs by Grade'],
            'media-grade-songs.update' => ['label' => 'Edit songs by class', 'module' => 'Songs by Grade'],
            'media-grade-songs.publish' => ['label' => 'Publish songs by class', 'module' => 'Songs by Grade'],
            'media-grade-songs.reorder' => ['label' => 'Reorder songs by class', 'module' => 'Songs by Grade'],
            'media-grade-songs.delete' => ['label' => 'Delete songs by class', 'module' => 'Songs by Grade'],
            'media-dhamma-songs.view' => ['label' => 'View Dhamma School songs', 'module' => 'Dhamma School Songs'],
            'media-dhamma-songs.create' => ['label' => 'Create Dhamma School songs', 'module' => 'Dhamma School Songs'],
            'media-dhamma-songs.update' => ['label' => 'Edit Dhamma School songs', 'module' => 'Dhamma School Songs'],
            'media-dhamma-songs.publish' => ['label' => 'Publish Dhamma School songs', 'module' => 'Dhamma School Songs'],
            'media-dhamma-songs.reorder' => ['label' => 'Reorder Dhamma School songs', 'module' => 'Dhamma School Songs'],
            'media-dhamma-songs.delete' => ['label' => 'Delete Dhamma School songs', 'module' => 'Dhamma School Songs'],
        ];
    }

    /**
     * @return list<string>
     */
    public static function technicalNames(): array
    {
        return array_keys(self::all());
    }

    public static function validate(): void
    {
        $names = self::technicalNames();

        if (count($names) !== count(array_unique($names))) {
            throw new \LogicException('The permission catalog contains duplicate technical names.');
        }

        foreach (self::all() as $name => $definition) {
            if (! preg_match('/^[a-z0-9][a-z0-9.-]*$/', $name)) {
                throw new \LogicException("Invalid permission technical name: {$name}");
            }
            if (trim($definition['label']) === '' || trim($definition['module']) === '') {
                throw new \LogicException("Permission {$name} requires a friendly label and module.");
            }
        }
    }
}
