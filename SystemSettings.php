<?php

namespace Piwik\Plugins\DashboardNoDragDrop;

use Piwik\Settings\FieldConfig;
use Piwik\Settings\Plugin\SystemSetting;

class SystemSettings extends \Piwik\Settings\Plugin\SystemSettings
{
    public SystemSetting $disableDragDrop;

    protected function init(): void
    {
        $this->disableDragDrop = $this->makeSetting(
            'disableDragDrop',
            true,
            FieldConfig::TYPE_BOOL,
            function (FieldConfig $field): void {
                $field->title = 'Disable dashboard drag and drop';
                $field->description = 'When enabled, dashboard widgets cannot be reordered by dragging them.';
                $field->uiControl = FieldConfig::UI_CONTROL_CHECKBOX;
            }
        );
    }
}
