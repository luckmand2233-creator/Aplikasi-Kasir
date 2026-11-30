<?php

class KategoriController extends SecureController
{
    function __construct()
    {
        parent::__construct();
        $this->tablename = 'kategori';
    }

    function index()
    {
        $db = $this->GetModel();
        $search = isset($this->request->search) && is_string($this->request->search)
            ? trim($this->request->search)
            : '';
        if ($search !== '') {
            $db->where('nama_kategori LIKE ?', ['%' . $search . '%']);
        }
        $db->orderBy('nama_kategori', 'ASC');
        $records = $db->get($this->tablename, null, ['id_kategori', 'nama_kategori']);
        $this->view->page_title = 'Kategori';
        return $this->render_view('kategori/list.php', (object) [
            'records' => $records ?: [],
            'search' => $search
        ]);
    }

    function add($formdata = null)
    {
        if ($formdata) {
            $name = isset($formdata['nama_kategori']) && is_string($formdata['nama_kategori'])
                ? trim($formdata['nama_kategori'])
                : '';
            if ($name === '' || strlen($name) > 100) {
                $this->set_page_error('Nama kategori wajib diisi (maksimal 100 karakter).');
            } else {
                $db = $this->GetModel();
                $db->where('nama_kategori', $name);
                if ($db->has($this->tablename)) {
                    $this->set_page_error('Nama kategori sudah digunakan.');
                } else {
                    $id = $db->insert($this->tablename, ['nama_kategori' => $name]);
                    if ($id) {
                        $this->set_flash_msg('Kategori berhasil ditambahkan.', 'success');
                        return $this->redirect('kategori');
                    }
                    $this->set_page_error();
                }
            }
        }
        $this->view->page_title = 'Tambah Kategori';
        return $this->render_view('kategori/form.php', (object) [
            'nama_kategori' => isset($formdata['nama_kategori']) && is_string($formdata['nama_kategori'])
                ? $formdata['nama_kategori']
                : ''
        ]);
    }

    function edit($id = null, $formdata = null)
    {
        $db = $this->GetModel();
        if ($formdata) {
            $name = isset($formdata['nama_kategori']) && is_string($formdata['nama_kategori'])
                ? trim($formdata['nama_kategori'])
                : '';
            if ($name === '' || strlen($name) > 100) {
                $this->set_page_error('Nama kategori wajib diisi (maksimal 100 karakter).');
            } else {
                $db->where('nama_kategori', $name)->where('id_kategori', $id, '!=');
                if ($db->has($this->tablename)) {
                    $this->set_page_error('Nama kategori sudah digunakan.');
                } else {
                    $db->where('id_kategori', $id);
                    if ($db->update($this->tablename, ['nama_kategori' => $name])) {
                        $this->set_flash_msg('Kategori berhasil diperbarui.', 'success');
                        return $this->redirect('kategori');
                    }
                    $this->set_page_error();
                }
            }
        }
        $db->where('id_kategori', $id);
        $record = $db->getOne($this->tablename, ['id_kategori', 'nama_kategori']);
        if (!$record) {
            http_response_code(404);
            return $this->redirect('kategori');
        }
        $record['nama_kategori'] = isset($formdata['nama_kategori']) && is_string($formdata['nama_kategori'])
            ? $formdata['nama_kategori']
            : $record['nama_kategori'];
        $this->view->page_title = 'Edit Kategori';
        return $this->render_view('kategori/form.php', (object) $record);
    }

    function delete($id = null)
    {
        Csrf::cross_check();
        $db = $this->GetModel();
        $db->where('id_kategori', $id);
        if ($db->delete($this->tablename)) {
            $this->set_flash_msg('Kategori berhasil dihapus. Produk terkait tetap tersimpan tanpa kategori.', 'success');
        } else {
            $this->set_flash_msg('Kategori gagal dihapus.', 'danger');
        }
        return $this->redirect('kategori');
    }
}
