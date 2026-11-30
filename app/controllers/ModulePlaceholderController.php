<?php

/** Shared landing page for menu modules that do not have data workflows yet. */
class ModulePlaceholderController extends SecureController
{
    protected $module_title = '';

    function index()
    {
        $this->view->page_title = $this->module_title;
        return $this->render_view('modules/placeholder.php', (object) [
            'title' => $this->module_title
        ]);
    }
}
