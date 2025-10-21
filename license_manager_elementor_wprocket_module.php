<?php

include_once __DIR__ . '/hooks.php';
include_once __DIR__ . '/src/Views/config.php';
include_once __DIR__ . '/src/Config/assets.php';

function license_manager_elementor_wprocket_module_config() { 
    return array(
        'name' => 'License Manager Elementor x Wp Rocket Module',
        'description' => 'Módulo responsável pelo gerenciamento das licenças do Elementor e Wp Rocket no WHMCS.',
        'version' => '1.0',
        'author' => 'Sourei',
        'fields' => array()
    );
}

function license_manager_elementor_wprocket_module_activate() {
    return array('status' => 'success', 'description' => 'Módulo ativado com sucesso!');
}

function license_manager_elementor_wprocket_module_deactivate() {
    return array('status' => 'success', 'description' => 'Módulo desativado com sucesso!');
}

function license_manager_elementor_wprocket_module_output() {
    echo lmew_assets();
    echo lmew_config();
}



?>