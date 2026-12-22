<?php

namespace Deployer;

require 'recipe/laravel.php';
require 'contrib/php-fpm.php';


// Project name
set('application', 'SDash');

// Project repository
set('repository', 'git@github.com:source-data/sdash.git');

// Deployment path
set('deploy_path', '/var/www/html/sdash.sourcedata.io');

set('php_fpm_version', '8.3');

// Hosts, selected with e.g. `dep deploy stage=prod`
host('dev')
    ->setHostname('sdash-dev.sourcedata.io')
    ->setRemoteUser('deployer')
    ->setLabels(['stage' => 'dev'])
    ->set('branch', 'master')
    ->set('frontend-release-tag', 'dev');
host('prod')
    ->setHostname('sdash.sourcedata.io')
    ->setRemoteUser('deployer')
    ->setLabels(['stage' => 'prod'])
    ->set('branch', 'prod_server')
    ->set('frontend-release-tag', 'prod');

set('default_selector', 'stage=dev');

// Tasks

// fetch frontend resources from github
task('frontend:fetch', function () {
    $frontendReleaseTag = get('frontend-release-tag');
    $frontendReleaseAssetName = 'public.tgz';
    run("cd {{release_path}} && .github/scripts/gh-dl-release.sh source-data/sdash $frontendReleaseTag $frontendReleaseAssetName && rm -rf public/ && tar -xvf public.tgz && rm public.tgz");
});

// frontend:fetch replaces public/, so it has to run before artisan:storage:link creates public/storage.
// The recipe's deploy task already runs artisan:storage:link and artisan:migrate.
before('artisan:storage:link', 'frontend:fetch');

// The deploy user needs to be allowed to reload php-fpm, e.g. in /etc/sudoers.d/deployer:
// deployer ALL=NOPASSWD:/usr/bin/systemctl reload php8.3-fpm
after('deploy', 'php-fpm:reload');
