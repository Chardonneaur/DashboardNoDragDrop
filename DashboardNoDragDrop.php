<?php

namespace Piwik\Plugins\DashboardNoDragDrop;

use Piwik\Plugin;

class DashboardNoDragDrop extends Plugin
{
    public function registerEvents(): array
    {
        return [
            'AssetManager.getJavaScriptFiles' => 'getJavaScriptFiles',
            'AssetManager.getStylesheetFiles' => 'getStylesheetFiles',
            'Template.jsGlobalVariables' => 'addJsGlobalVariables',
        ];
    }

    public function getJavaScriptFiles(array &$jsFiles): void
    {
        $jsFiles[] = 'plugins/DashboardNoDragDrop/javascripts/dashboardNoDragDrop.js';
    }

    public function getStylesheetFiles(array &$stylesheets): void
    {
        $stylesheets[] = 'plugins/DashboardNoDragDrop/stylesheets/dashboardNoDragDrop.less';
    }

    public function addJsGlobalVariables(string &$out): void
    {
        $settings = new SystemSettings();

        $out .= sprintf(
            "piwik.dashboardNoDragDropEnabled = %s;\n",
            json_encode((bool) $settings->disableDragDrop->getValue())
        );
    }
}
