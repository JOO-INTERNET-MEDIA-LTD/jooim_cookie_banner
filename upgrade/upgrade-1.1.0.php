<?php
if (!defined('_PS_VERSION_')) { exit; }
function upgrade_module_1_1_0($module)
{
    // Existing hook registrations remain valid. Missing settings default to Basic;
    // schema 2 deliberately invalidates old choices without mutating shop settings.
    return $module->registerHook('displayHeader') && $module->registerHook('displayFooter');
}
