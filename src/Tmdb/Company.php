<?php

declare(strict_types=1);

#############################################################################
# TMDbAPIPHP                                    ed (github user: duck7000)  #
# written by ed (github user: duck7000)                                     #
# ------------------------------------------------------------------------- #
# This program is free software; you can redistribute and/or modify it      #
# under the terms of the GNU General Public License (see doc/LICENSE)       #
#############################################################################

namespace Tmdb;

use Psr\Log\LoggerInterface;
use Psr\SimpleCache\CacheInterface;

/**
 * Get Company info based on company ID
 * @author ed (github user: duck7000)
 */
class Company extends MdbBase
{

    protected array $companyResults = array();

    /**
     * @param Config $config OPTIONAL override default config
     * @param Logger $cache OPTIONAL override the default logger with a custom one.
     * @param CacheInterface $cache OPTIONAL override the default cache with any PSR-16 cache.
     */
    public function __construct(?Config $config = null, ?LoggerInterface $logger = null, ?CacheInterface $cache = null)
    {
        parent::__construct($config, $logger, $cache);
    }

    /**
     * Fetch company info based on a company Id
     * @param int $tmdbId input TMDb company ID
     * @return array
     */
    public function fetchCompany(int $tmdbId): array
    {
        // Data request
        $resultData = $this->api->doTypeLookup($tmdbId, "company");
        if (empty($resultData) || empty((array) $resultData)) {
            return $this->companyResults;
        }
        $this->companyResults = array(
            'id' => $resultData->id ?? null,
            'name' => $resultData->name ?? null,
            'description' => $resultData->description ?? null,
            'headquarters' => $resultData->headquarters ?? null,
            'homepage' => $resultData->homepage ?? null,
            'originCountry' => $resultData->origin_country ?? null,
            'parentCompany' => $resultData->parent_company ?? null,
            'logoImgUrl' => isset($resultData->logo_path) ?
                                  $this->config->baseImageUrl . '/' .
                                  $this->config->logoImageSize .
                                  $resultData->logo_path : null
        );
        return $this->companyResults;
    }

}
