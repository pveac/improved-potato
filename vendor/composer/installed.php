<?php return array(
    'root' => array(
        'name' => 'name/test',
        'pretty_version' => '1.0.0+no-version-set',
        'version' => '1.0.0.0',
        'reference' => null,
        'type' => 'project',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => true,
    ),
    'versions' => array(
        'name/plib' => array(
            'pretty_version' => 'dev-main',
            'version' => 'dev-main',
            'reference' => '6cdea5efdae7cdfa03eb439d2c00cea47dc5389b',
            'type' => 'library',
            'install_path' => __DIR__ . '/../name/plib',
            'aliases' => array(
                0 => '9999999-dev',
            ),
            'dev_requirement' => false,
        ),
        'name/test' => array(
            'pretty_version' => '1.0.0+no-version-set',
            'version' => '1.0.0.0',
            'reference' => null,
            'type' => 'project',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
    ),
);
