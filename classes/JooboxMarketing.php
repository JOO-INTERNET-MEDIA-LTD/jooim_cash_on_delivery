<?php
trait JooimCodJooboxMarketing
{
    protected function getJooboxSupportUrl()
    {
        $language = isset($this->context->language) ? $this->context->language : null;
        $iso = $language && isset($language->iso_code) ? Tools::strtolower((string) $language->iso_code) : 'en';
        $locale = '';

        if ($language) {
            if (isset($language->locale) && $language->locale) {
                $locale = (string) $language->locale;
            } elseif (isset($language->language_code) && $language->language_code) {
                $locale = (string) $language->language_code;
            }
        }

        $locale = Tools::strtolower(str_replace('_', '-', $locale));

        if ($locale === 'de-at') {
            return 'https://joobox.eu/de-at/unterstutzung';
        }
        if ($locale === 'de-ch') {
            return 'https://joobox.eu/de-ch/unterstutzung';
        }
        if ($locale === 'en-ca') {
            return 'https://joobox.eu/en-ca/support';
        }
        if ($locale === 'fr-ca') {
            return 'https://joobox.eu/fr-ca/support';
        }

        switch ($iso) {
            case 'sk':
                return 'https://joobox.eu/sk-sk/podpora';
            case 'cs':
                return 'https://joobox.eu/cs-cz/podpora';
            case 'de':
                return 'https://joobox.eu/de-de/unterstutzung';
            case 'fr':
                return 'https://joobox.eu/fr-fr/soutien';
            case 'it':
                return 'https://joobox.eu/it-it/supporto';
            case 'pl':
                return 'https://joobox.eu/pl-pl/wsparcie';
            case 'en':
            default:
                return 'https://joobox.eu/en-gb/support';
        }
    }

    protected function renderJooboxSupportPanel()
    {
        $url = 'https://support.joobox.eu';
        $github = 'https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery';

        return '<div class="panel jooim-support jooim-cod-support-panel">'
            .'<h3><i class="icon-life-ring"></i> '.$this->l('Joobox support for this module').'</h3>'
            .'<p>'.$this->l('This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available for customers using Joobox PrestaShop Cloud or another paid service explicitly agreed with JOO INTERNET MEDIA LTD.').'</p>'
            .'<p><a class="btn btn-primary" href="'.htmlspecialchars($url, ENT_QUOTES, 'UTF-8').'" target="_blank" rel="noopener noreferrer">'.$this->l('Get Joobox support').'</a> '
            .'<a class="btn btn-default" href="'.htmlspecialchars($github, ENT_QUOTES, 'UTF-8').'" target="_blank" rel="noopener noreferrer">GitHub</a></p>'
            .'</div>';
    }


    protected function getGithubApiUrl()
    {
        return 'https://api.github.com/repos/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest';
    }

    protected function getGithubReleasesUrl()
    {
        return 'https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases';
    }

    protected function renderUpdateCheckPanel()
    {
        $result = $this->getLatestGithubReleaseVersion((bool) Tools::getValue('jooim_refresh_update'));
        $latest = $result['version'] ? $result['version']
            : ($result['status'] === 'unavailable' ? $this->l('Not available') : $this->l('Unknown'));
        $statusClass = 'alert alert-info';
        $statusText = $this->l('Unable to verify the latest version from GitHub. Check releases manually.');

        if ($result['version']) {
            if (version_compare($result['version'], $this->version, '>')) {
                $statusClass = 'alert alert-warning';
                $statusText = $this->l('A new module version is available.');
            } else {
                $statusClass = 'alert alert-success';
                $statusText = $this->l('Module is up to date.');
            }
        } elseif ($result['status'] === 'unavailable') {
            $statusText = $this->l('No public release is available yet, or the repository is not publicly accessible.');
        } elseif (!empty($result['error']) && preg_match('/^HTTP \d{1,3}$/', $result['error'])) {
            $statusText = $this->l('GitHub check failed: ').$result['error'];
        }

        $refreshUrl = AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'&jooim_refresh_update=1';

        $html = '<div class="panel jooim-updates jooim-cod-update-panel">';
        $html .= '<h3><i class="icon-refresh"></i> '.$this->l('Update check').'</h3>';
        $html .= '<p><strong>'.$this->l('Current module version').':</strong> '.htmlspecialchars($this->version, ENT_QUOTES, 'UTF-8').'</p>';
        $html .= '<p><strong>'.$this->l('Latest version on GitHub').':</strong> '.htmlspecialchars($latest, ENT_QUOTES, 'UTF-8').'</p>';
        if (!empty($result['checked_at'])) {
            $html .= '<p><strong>'.$this->l('Last checked').':</strong> '.htmlspecialchars($result['checked_at'], ENT_QUOTES, 'UTF-8').'</p>';
        }
        $html .= '<div class="'.$statusClass.'"><strong>'.$this->l('Update status').':</strong> '.htmlspecialchars($statusText, ENT_QUOTES, 'UTF-8').'</div>';
        $html .= '<p>'.$this->l('For PrestaShop installation, do not use GitHub automatic "Source code ZIP". Use only the installation ZIP file from the release assets.').'</p>';
        $html .= '<p><a class="btn btn-primary" href="'.htmlspecialchars($this->getGithubReleasesUrl(), ENT_QUOTES, 'UTF-8').'" target="_blank" rel="noopener noreferrer">'.$this->l('Open GitHub Releases').'</a> ';
        $html .= '<a class="btn btn-default" href="'.htmlspecialchars($refreshUrl, ENT_QUOTES, 'UTF-8').'">'.$this->l('Refresh update status').'</a></p>';
        $html .= '</div>';

        return $html;
    }

    protected function getLatestGithubReleaseVersion($forceRefresh = false)
    {
        $cacheVersion = 'JOOIM_COD_GITHUB_LATEST_VERSION';
        $cacheChecked = 'JOOIM_COD_GITHUB_CHECKED_AT';
        $cacheError = 'JOOIM_COD_GITHUB_ERROR';
        $cacheStatus = 'JOOIM_COD_GITHUB_STATUS';
        $checkedAt = Configuration::getGlobalValue($cacheChecked);
        $status = Configuration::getGlobalValue($cacheStatus);
        $ttl = $status === 'ok' ? 21600 : 1800;

        if (!$forceRefresh && in_array($status, array('ok', 'unavailable', 'error'), true)
            && $checkedAt && (time() - strtotime($checkedAt)) >= 0 && (time() - strtotime($checkedAt)) < $ttl) {
            return array(
                'version' => Configuration::getGlobalValue($cacheVersion),
                'checked_at' => $checkedAt,
                'error' => Configuration::getGlobalValue($cacheError),
                'status' => $status,
            );
        }

        $response = $this->downloadGithubJson($this->getGithubApiUrl());
        $version = '';
        $error = '';
        $status = 'error';

        if ($response['success']) {
            $data = json_decode($response['body'], true);
            if (is_array($data) && isset($data['tag_name']) && is_string($data['tag_name'])
                && preg_match('/^v?\d+(?:\.\d+){1,3}(?:-[0-9A-Za-z.-]+)?$/i', $data['tag_name'])) {
                $version = preg_replace('/^v/i', '', (string) $data['tag_name']);
                $status = 'ok';
            } else {
                $error = 'Invalid GitHub API response.';
            }
        } elseif (isset($response['http_code']) && (int) $response['http_code'] === 404) {
            $status = 'unavailable';
        } else {
            $error = $response['error'];
        }

        $now = date('Y-m-d H:i:s');
        Configuration::updateGlobalValue($cacheVersion, $version);
        Configuration::updateGlobalValue($cacheChecked, $now);
        Configuration::updateGlobalValue($cacheError, $error);
        Configuration::updateGlobalValue($cacheStatus, $status);

        return array('version' => $version, 'checked_at' => $now, 'error' => $error, 'status' => $status);
    }

    protected function downloadGithubJson($url)
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);
            curl_setopt($ch, CURLOPT_USERAGENT, 'jooim-cod-update-checker');
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/vnd.github+json'));
            $body = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            if ($body !== false && $httpCode >= 200 && $httpCode < 300) {
                return array('success' => true, 'body' => $body, 'error' => '', 'http_code' => $httpCode);
            }

            return array('success' => false, 'body' => '', 'error' => 'HTTP '.$httpCode, 'http_code' => $httpCode);
        }

        $context = stream_context_create(array(
            'http' => array(
                'method' => 'GET',
                'timeout' => 6,
                'follow_location' => 0,
                'ignore_errors' => true,
                'header' => "User-Agent: jooim-cod-update-checker\r\nAccept: application/vnd.github+json\r\n",
            ),
        ));
        $http_response_header = array();
        $body = @file_get_contents($url, false, $context);
        $httpCode = 0;
        foreach ($http_response_header as $header) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $match)) { $httpCode = (int) $match[1]; }
        }

        if ($body === false || $httpCode < 200 || $httpCode >= 300) {
            return array('success' => false, 'body' => '', 'error' => 'HTTP '.$httpCode, 'http_code' => $httpCode);
        }

        return array('success' => true, 'body' => $body, 'error' => '', 'http_code' => $httpCode);
    }


}
