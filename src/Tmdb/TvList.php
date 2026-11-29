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
 * Tv lists on TMDb API
 * @author ed (github user: duck7000)
 */
class TvList extends MdbBase
{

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
     * Get list of popular tv shows
     * @return array
     */
    public function popularTv(): array
    {
        return $this->fetchList("popular", 25);
    }

    /**
     * Get list of top rated tv shows
     * @return array
     */
    public function topRatedTv(): array
    {
        return $this->fetchList("top_rated", 25);
    }

    /**
     * Get list of on the air tv shows
     * @return array
     */
    public function onTheAirTv(): array
    {
        return $this->fetchList("on_the_air", 25);
    }

    /**
     * Get list of airing today tv shows
     * @return array
     */
    public function airingTodayTv(): array
    {
        return $this->fetchList("airing_today", 25);
    }

    /**
     * Fetch data for lists tv series
     * @param string $type list type: airing_today, on_the_air, top_rated, popular
     * @param int $pages how many pages of data to return
     * @return array
     */
    private function fetchList(string $type, int $pages): array
    {
        $results = array();
        $resultData = $this->api->doListLookup("tv", $type, $pages);
        if (empty($resultData) || empty((array) $resultData)) {
            return $results;
        }
        foreach ($resultData as $data) {
            // results array
            $results[] = array(
                'id' => $data->id ?? null,
                'name' => $data->name ?? null,
                'originalName' => $data->original_name ?? null,
                'firstAirDate' => $data->first_air_date ?? null,
                'popularity' => $data->popularity ?? null,
                'voteCount' => $data->vote_count ?? null,
                'voteAverage' => $data->vote_average ?? null,
                'posterImgPath' => isset($data->poster_path) ?
                                         $this->config->baseImageUrl . '/' .
                                         $this->config->posterImageSize .
                                         $data->poster_path : null
            );
        }
        return $results;
    }

}
