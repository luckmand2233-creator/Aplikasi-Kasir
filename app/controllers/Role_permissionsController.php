<?php
class Role_permissionsController extends SecureController
{
    function index()
    {
        $permissions = [];
        foreach (ACL::$role_pages as $role => $pages) {
            foreach ($pages as $page => $actions) {
                $permissions[] = [
                    'role' => ucwords($role),
                    'page' => make_readable($page),
                    'actions' => is_array($actions) ? implode(', ', $actions) : 'Semua akses'
                ];
            }
        }
        $this->view->page_title = 'Role Permissions';
        return $this->render_view('role_permissions/list.php', (object) [
            'records' => $permissions
        ]);
    }
}
