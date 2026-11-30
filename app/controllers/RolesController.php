<?php

/**
 * Displays the role definitions currently configured for the application.
 * Roles are configured in Menu and ACL, so this page is intentionally read-only.
 */
class RolesController extends SecureController
{
    private function get_roles()
    {
        $roles = [];
        foreach (Menu::$role as $role) {
            $roles[] = [
                'id' => $role['id'],
                'name' => $role['value']
            ];
        }
        return $roles;
    }

    function index()
    {
        $roles = $this->get_roles();
        $search = isset($this->request->search) && is_string($this->request->search)
            ? trim($this->request->search)
            : '';
        if ($search !== '') {
            $roles = array_values(array_filter($roles, function ($role) use ($search) {
                return stripos($role['name'], $search) !== false || (string) $role['id'] === $search;
            }));
        }

        $data = new stdClass();
        $data->records = $roles;
        $data->total_records = count($roles);
        $data->search = $search;
        $this->view->page_title = 'Roles';
        return $this->render_view('roles/list.php', $data);
    }

    function view($role_id = null)
    {
        $roles = $this->get_roles();
        $role = null;
        foreach ($roles as $item) {
            if ((string) $item['id'] === (string) $role_id) {
                $role = $item;
                break;
            }
        }
        if ($role === null) {
            http_response_code(404);
            $this->set_page_error('Role tidak ditemukan');
            return $this->render_view('roles/list.php', (object) [
                'records' => $roles,
                'total_records' => count($roles),
                'search' => ''
            ]);
        }

        $this->view->page_title = 'View Role';
        return $this->render_view('roles/view.php', (object) $role);
    }
}
