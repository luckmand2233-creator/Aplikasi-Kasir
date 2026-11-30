<?php

/**
 * SharedController Controller
 * @category  Controller / Model
 */
class SharedController extends BaseController
{
    /**
     * pelanggan_nama_pelanggan_option_list Model Action
     * @return array
     */
    function pelanggan_nama_pelanggan_option_list()
    {
        $db = $this->GetModel();
        $sqltext = 'SELECT  DISTINCT id_pelanggan AS value,nama_pelanggan AS label FROM pelanggan';
        $queryparams = null;
        $arr = $db->rawQuery($sqltext, $queryparams);
        return $arr;
    }

    /**
     * transaksi_id_pelanggan_option_list Model Action
     * @return array
     */
    function transaksi_id_pelanggan_option_list()
    {
        $db = $this->GetModel();
        $sqltext = 'SELECT  DISTINCT id_pelanggan AS value,nama_pelanggan AS label FROM pelanggan';
        $queryparams = null;
        $arr = $db->rawQuery($sqltext, $queryparams);
        return $arr;
    }

    /**
     * transaksi_detail_id_barang_option_list Model Action
     * @return array
     */
    function transaksi_detail_id_barang_option_list()
    {
        $db = $this->GetModel();
        $sqltext = 'SELECT  DISTINCT id_barang AS value,nama_barang AS label FROM barang';
        $queryparams = null;
        $arr = $db->rawQuery($sqltext, $queryparams);
        return $arr;
    }

    /**
     * user_nama_value_exist Model Action
     * @return array
     */
    function user_nama_value_exist($val)
    {
        $db = $this->GetModel();
        $db->where('nama', $val);
        $exist = $db->has('user');
        return $exist;
    }

    /**
     * user_email_value_exist Model Action
     * @return array
     */
    function user_email_value_exist($val)
    {
        $db = $this->GetModel();
        $db->where('email', $val);
        $exist = $db->has('user');
        return $exist;
    }
}
