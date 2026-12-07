<?php
/**
 * User Page Controller
 * @category  Controller
 */
class UserController extends SecureController
{
    function __construct()
    {
        parent::__construct();
        $this->tablename = 'user';
    }
    /**
     * List page records
     * @param $fieldname (filter record by a field)
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
    function index($fieldname = null, $fieldvalue = null)
    {
        $request = $this->request;
        $db = $this->GetModel();
        $tablename = $this->tablename;
        $fields = ['id_user', 'nama', 'email', 'role', 'aktif'];
        // The retired customer portal accounts are disabled and are not staff.
        // Keep their rows in the database for historical references, but omit
        // them from the Owner's staff management screen.
        $db->where('user.role', ['Owner', 'Kasir'], 'in');
        $pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
        //search table record
        if (!empty($request->search)) {
            $text = trim($request->search);
            $search_condition = "(
				user.id_user LIKE ? OR 
				user.nama LIKE ? OR 
				user.email LIKE ? OR 
				user.role LIKE ?
			)";
            $search_params = ["%$text%", "%$text%", "%$text%", "%$text%"];
            //setting search conditions
            $db->where($search_condition, $search_params);
            //template to use when ajax search
            $this->view->search_template = 'user/search.php';
        }
        $this->apply_list_order([
            'id_user' => 'user.id_user',
            'nama' => 'user.nama',
            'email' => 'user.email',
            'role' => 'user.role'
        ], 'user.id_user');
        if ($fieldname && in_array($fieldname, ['id_user', 'nama', 'email', 'role'], true)) {
            $db->where($fieldname, $fieldvalue); //filter by a single field name
        }
        $tc = $db->withTotalCount();
        $records = $db->get($tablename, $pagination, $fields);
        $records_count = count($records);
        $total_records = intval($tc->totalCount);
        $page_limit = $pagination[1];
        $total_pages = ceil($total_records / $page_limit);
        $data = new stdClass();
        $data->records = $records;
        $data->record_count = $records_count;
        $data->total_records = $total_records;
        $data->total_page = $total_pages;
        if ($db->getLastError()) {
            $this->set_page_error();
        }
        $page_title = $this->view->page_title = 'User';
        $this->view->report_filename = date('Y-m-d') . '-' . $page_title;
        $this->view->report_title = $page_title;
        $this->view->report_layout = 'report_layout.php';
        $this->view->report_paper_size = 'A4';
        $this->view->report_orientation = 'portrait';
        $this->render_view('user/list.php', $data); //render the full page
    }
    /**
     * View record detail
     * @param $rec_id (select record by table primary key)
     * @param $value value (select record by value of field name(rec_id))
     * @return BaseView
     */
    function view($rec_id = null, $value = null)
    {
        $request = $this->request;
        $db = $this->GetModel();
        $rec_id = $this->rec_id = urldecode($rec_id);
        $tablename = $this->tablename;
        $fields = ['id_user', 'nama', 'email', 'role'];
        if ($value && in_array($rec_id, ['id_user', 'nama', 'email', 'role'], true)) {
            $db->where($rec_id, urldecode($value)); //select record based on field name
        } else {
            $db->where('user.id_user', $rec_id); //select record based on primary key
        }
        $record = $db->getOne($tablename, $fields);
        if ($record) {
            $page_title = $this->view->page_title = 'View  User';
            $this->view->report_filename = date('Y-m-d') . '-' . $page_title;
            $this->view->report_title = $page_title;
            $this->view->report_layout = 'report_layout.php';
            $this->view->report_paper_size = 'A4';
            $this->view->report_orientation = 'portrait';
        } else {
            if ($db->getLastError()) {
                $this->set_page_error();
            } else {
                $this->set_page_error('No record found');
            }
        }
        return $this->render_view('user/view.php', $record);
    }
    /**
     * Insert new record to the database table
     * @param $formdata array() from $_POST
     * @return BaseView
     */
    function add($formdata = null)
    {
        if ($formdata) {
            $db = $this->GetModel();
            $tablename = $this->tablename;
            $request = $this->request;
            //fillable fields
            $fields = $this->fields = ['nama', 'email', 'password'];
            $postdata = $this->format_request_data($formdata);
            $cpassword = $postdata['confirm_password'] ?? '';
            $password = $postdata['password'] ?? '';
            if ($cpassword != $password) {
                $this->view->page_error[] = 'Your password confirmation is not consistent';
            }
            $this->rules_array = [
                'nama' => 'required',
                'email' => 'required|valid_email',
                'password' => 'required|min_len,6'
            ];
            $this->sanitize_array = [
                'nama' => 'sanitize_string',
                'email' => 'sanitize_string',
            ];
            $this->filter_vals = true; //set whether to remove empty fields
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            // Staff accounts created here always receive the Kasir role.
            $modeldata['role'] = 'Kasir';
            $modeldata['aktif'] = 1;
            $password_text = $modeldata['password'] ?? '';
            //update modeldata with the password hash
            $modeldata['password'] = $this->modeldata['password'] = password_hash($password_text, PASSWORD_DEFAULT);
            if (isset($modeldata['nama'])) {
                $db->where('nama', $modeldata['nama']);
                if ($db->has($tablename)) {
                    $this->view->page_error[] = $modeldata['nama'] . ' Already exist!';
                }
            }
            if (isset($modeldata['email'])) {
                $db->where('email', $modeldata['email']);
                if ($db->has($tablename)) {
                    $this->view->page_error[] = $modeldata['email'] . ' Already exist!';
                }
            }
            if ($this->validated()) {
                $rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
                if ($rec_id) {
                    $this->set_flash_msg('Record added successfully', 'success');
                    return $this->redirect('user');
                } else {
                    $this->set_page_error();
                }
            }
        }
        $page_title = $this->view->page_title = 'Add New User';
        $this->render_view('user/add.php');
    }
    /**
     * Update table record with formdata
     * @param $rec_id (select record by table primary key)
     * @param $formdata array() from $_POST
     * @return array
     */
    function edit($rec_id = null, $formdata = null)
    {
        $request = $this->request;
        $db = $this->GetModel();
        $this->rec_id = $rec_id;
        $tablename = $this->tablename;
        //editable fields
        $fields = ['id_user', 'nama', 'role'];
        $this->fields = ['nama'];
        if ($formdata) {
            $postdata = $this->format_request_data($formdata);
            $this->rules_array = [
                'nama' => 'required',
            ];
            $this->sanitize_array = [
                'nama' => 'sanitize_string',
            ];
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            //Check if Duplicate Record Already Exit In The Database
            if (isset($modeldata['nama'])) {
                $db->where('nama', $modeldata['nama'])->where('id_user', $rec_id, '!=');
                if ($db->has($tablename)) {
                    $this->view->page_error[] = $modeldata['nama'] . ' Already exist!';
                }
            }
            if ($this->validated()) {
                $db->where('user.id_user', $rec_id);
                $bool = $db->update($tablename, $modeldata);
                $numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
                if ($bool && $numRows) {
                    $this->set_flash_msg('Record updated successfully', 'success');
                    return $this->redirect('user');
                } else {
                    if ($db->getLastError()) {
                        $this->set_page_error();
                    } elseif (!$numRows) {
                        //not an error, but no record was updated
                        $page_error = 'No record updated';
                        $this->set_page_error($page_error);
                        $this->set_flash_msg($page_error, 'warning');
                        return $this->redirect('user');
                    }
                }
            }
        }
        $db->where('user.id_user', $rec_id);
        $data = $db->getOne($tablename, $fields);
        $page_title = $this->view->page_title = 'Edit  User';
        if (!$data) {
            $this->set_page_error();
        }
        return $this->render_view('user/edit.php', $data);
    }
    /**
     * Update single field
     * @param $rec_id (select record by table primary key)
     * @param $formdata array() from $_POST
     * @return array
     */
    function editfield($rec_id = null, $formdata = null)
    {
        $db = $this->GetModel();
        $this->rec_id = $rec_id;
        $tablename = $this->tablename;
        //editable fields
        $fields = ['id_user', 'nama'];
        $this->fields = ['nama'];
        $page_error = null;
        if ($formdata) {
            $postdata = [];
            $fieldname = $formdata['name'];
            $fieldvalue = $formdata['value'];
            $postdata[$fieldname] = $fieldvalue;
            $postdata = $this->format_request_data($postdata);
            $this->rules_array = [
                'nama' => 'required',
            ];
            $this->sanitize_array = [
                'nama' => 'sanitize_string',
            ];
            $this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            if ($fieldname !== 'nama') {
                render_error('Field ini tidak dapat diubah di halaman pengguna.');
                return null;
            }
            //Check if Duplicate Record Already Exit In The Database
            if (isset($modeldata['nama'])) {
                $db->where('nama', $modeldata['nama'])->where('id_user', $rec_id, '!=');
                if ($db->has($tablename)) {
                    $this->view->page_error[] = $modeldata['nama'] . ' Already exist!';
                }
            }
            if ($this->validated()) {
                $db->where('user.id_user', $rec_id);
                $bool = $db->update($tablename, $modeldata);
                $numRows = $db->getRowCount();
                if ($bool && $numRows) {
                    return render_json([
                        'num_rows' => $numRows,
                        'rec_id' => $rec_id
                    ]);
                } else {
                    if ($db->getLastError()) {
                        $page_error = $db->getLastError();
                    } elseif (!$numRows) {
                        $page_error = 'No record updated';
                    }
                    render_error($page_error);
                }
            } else {
                render_error($this->view->page_error);
            }
        }
        return null;
    }
    /**
     * Delete record from the database
     * Support multi delete by separating record id by comma.
     * @return BaseView
     */
    function delete($rec_id = null)
    {
        Csrf::cross_check();
        $request = $this->request;
        $db = $this->GetModel();
        $tablename = $this->tablename;
        $this->rec_id = $rec_id;
        // Keep account rows referenced by transaction/audit history. This action
        // is a deactivation, never a physical delete.
        $arr_rec_id = array_map('trim', explode(',', $rec_id));
        $active_user = get_session('user_data');
        $active_id = !empty($active_user['id_user']) ? (int) $active_user['id_user'] : 0;
        $arr_rec_id = array_values(array_filter($arr_rec_id, function ($id) use ($active_id) {
            return ctype_digit((string) $id) && (int) $id !== $active_id;
        }));
        if (!$arr_rec_id) {
            $this->set_flash_msg('Akun yang sedang digunakan tidak dapat dinonaktifkan.', 'warning');
            return $this->redirect('user');
        }
        $db->where('user.id_user', $arr_rec_id, 'in')->where('role', 'Owner', '!=');
        $bool = $db->update($tablename, ['aktif' => 0, 'login_session_key' => null]);
        if ($bool) {
            $this->set_flash_msg('Akun Kasir berhasil dinonaktifkan. Riwayat tetap tersimpan.', 'success');
        } elseif ($db->getLastError()) {
            $page_error = $db->getLastError();
            $this->set_flash_msg($page_error, 'danger');
        }
        return $this->redirect('user');
    }

    /** Reactivate a previously disabled Kasir account. */
    function activate($rec_id = null)
    {
        Csrf::cross_check();
        $id = (int) $rec_id;
        if ($id < 1) {
            $this->set_flash_msg('Akun tidak valid.', 'danger');
            return $this->redirect('user');
        }
        $db = $this->GetModel();
        $db->where('id_user', $id)->where('role', 'Kasir');
        $updated = $db->update($this->tablename, ['aktif' => 1]);
        $this->set_flash_msg($updated ? 'Akun Kasir diaktifkan kembali.' : 'Akun tidak ditemukan atau bukan Kasir.', $updated ? 'success' : 'warning');
        return $this->redirect('user');
    }

    /** Set a new password for an employee who cannot sign in. */
    function reset_password($rec_id = null, $formdata = null)
    {
        $id = (int) $rec_id;
        $db = $this->GetModel();
        $db->where('id_user', $id)->where('role', 'Kasir');
        $staff = $db->getOne($this->tablename, ['id_user', 'nama', 'email', 'role', 'aktif']);
        if (!$staff) {
            $this->set_flash_msg('Akun Kasir tidak ditemukan.', 'warning');
            return $this->redirect('user');
        }

        if ($formdata) {
            Csrf::cross_check();
            $password = $formdata['password'] ?? '';
            $confirmation = $formdata['confirm_password'] ?? '';
            if (!is_string($password) || strlen($password) < 8) {
                $this->set_page_error('Password baru minimal 8 karakter.');
            } elseif (!is_string($confirmation) || !hash_equals($password, $confirmation)) {
                $this->set_page_error('Konfirmasi password tidak sama.');
            } else {
                $db->where('id_user', $id)->where('role', 'Kasir');
                $updated = $db->update($this->tablename, [
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'login_session_key' => null
                ]);
                if ($updated) {
                    $this->set_flash_msg('Password akun ' . $staff['nama'] . ' berhasil diganti.', 'success');
                    return $this->redirect('user');
                }
                $this->set_page_error('Password gagal diperbarui. Silakan coba lagi.');
            }
        }

        $this->view->page_title = 'Ganti Password Kasir';
        return $this->render_view('user/reset_password.php', $staff);
    }
}
