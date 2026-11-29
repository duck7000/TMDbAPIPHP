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
 * User account info, favorites, rated, watchlist at TMDb API
 * @author ed (github user: duck7000)
 */
class UserAccount extends MdbBase
{

    protected array $details = array();
    protected array $lists = array();

    /**
     * @param int $id TMDb account id
     * @param Config $config OPTIONAL override default config
     * @param Logger $cache OPTIONAL override the default logger with a custom one.
     * @param CacheInterface $cache OPTIONAL override the default cache with any PSR-16 cache.
     */
    public function __construct(int $id, ?Config $config = null, ?LoggerInterface $logger = null, ?CacheInterface $cache = null)
    {
        parent::__construct($config, $logger, $cache);
        $this->setid($id);
    }

    /**
     * Fetch user account details
     * @return array
     */
    public function details(): array
    {
        // Data request
        $resultData = $this->api->doUserAccountListLookup($this->tmdbID, "details");
        if (empty($resultData) || empty((array) $resultData)) {
            return $this->details;
        }
        $this->details = array(
            'id' => $resultData->id ?? null,
            'name' => $resultData->name ?? null,
            'username' => $resultData->username ?? null
        );
        return $this->details;
    }

    /**
     * Get a users list of custom lists.
     * @return array
     */
    public function lists(): array
    {
        // Data request
        $resultListData = $this->api->doUserAccountListLookup($this->tmdbID, "lists");
        if (empty($resultListData) || empty((array) $resultListData)) {
            return $this->lists;
        }
        foreach ($resultListData as $resultData) {
            $this->lists[] = array(
                'id' => $resultData->id ?? null,
                'name' => $resultData->name ?? null,
                'description' => $resultData->description ?? null,
                'favoriteCount' => $resultData->favorite_count ?? null,
                'itemCount' => $resultData->item_count ?? null,
                'listType' => $resultData->list_type ?? null,
                'posterImgPath' => isset($resultData->poster_path) ?
                                         $this->config->baseImageUrl . '/' .
                                         $this->config->posterImageSize .
                                         $resultData->poster_path : null
            );
        }
        return $this->lists;
    }

    /**
     * Get user favorite movies
     * @return array
     */
    public function favoriteMovie(): array
    {
        return $this->userList($this->tmdbID, "favorite", "movies");
    }

    /**
     * Get user favorite tv shows
     * @return array
     */
    public function favoriteTv(): array
    {
        return $this->userList($this->tmdbID, "favorite", "tv");
    }

    /**
     * Get user rated movies
     * @return array
     */
    public function ratedMovie(): array
    {
        return $this->userList($this->tmdbID, "rated", "movies");
    }

    /**
     * Get user rated tv shows
     * @return array
     */
    public function ratedTv(): array
    {
        return $this->userList($this->tmdbID, "rated", "tv");
    }

    /**
     * Get user watchlist movies
     * @return array
     */
    public function watchlistMovie(): array
    {
        return $this->userList($this->tmdbID, "watchlist", "movies");
    }

    /**
     * Get user watchlist tv shows
     * @return array
     */
    public function watchlistTv(): array
    {
        return $this->userList($this->tmdbID, "watchlist", "tv");
    }

    /**
     * Fetch data for user lists
     * @param int $id input account Id
     * @param string $listType account lookup list type: details, favorite, rated, watchlist
     * @param string $mediaType account lookup media type: movies, tv
     * @return array
     */
    private function userList(int $id, string $listType, string $mediaType): array
    {
        $results = array();
        $listData = $this->api->doUserAccountListLookup($id, $listType, $mediaType);
        if (empty($listData) || empty((array) $listData)) {
            return $results;
        }
        foreach ($listData as $data) {
            if ($mediaType == 'movies') {
                $results[] = array(
                    'id' => $data->id ?? null,
                    'title' => $data->title ?? null,
                    'originalTitle' => $data->original_title ?? null,
                    'releaseDate' => $data->release_date ?? null,
                    'popularity' => $data->popularity ?? null,
                    'voteCount' => $data->vote_count ?? null,
                    'voteAverage' => $data->vote_average ?? null,
                    'posterImgPath' => isset($data->poster_path) ?
                                             $this->config->baseImageUrl . '/' .
                                             $this->config->posterImageSize .
                                             $data->poster_path : null
                );
            } else {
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
        }
        return $results;
    }

}
