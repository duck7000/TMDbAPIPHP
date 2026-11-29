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
 * A person on TMDb API
 * @author ed (github user: duck7000)
 */
class Person extends MdbBase
{

    protected $results = array();

    /**
     * @param int $id TMDb person id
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
     * Fetch person data of a TMDb ID
     * @see wikipages for details
     * @return array
     */
    public function fetchPersonData(): array
    {
        // Data request
        $data = $this->api->doLookup($this->tmdbID, "person");
        if (empty($data) || empty((array) $data)) {
            return $this->results;
        }
        // also known as
        $alsoKnownAsResults = array();
        if (isset($data->also_known_as) &&
            is_array($data->also_known_as) &&
            count($data->also_known_as) > 0
           )
        {
            foreach ($data->also_known_as as $alsoKnownAs) {
                if (!empty($alsoKnownAs)) {
                    $alsoKnownAsResults[] = $alsoKnownAs;
                }
            }
        }
        // credits as cast
        $castResults = array();
        if (isset($data->combined_credits->cast) &&
            is_array($data->combined_credits->cast) &&
            count($data->combined_credits->cast) > 0
           )
        {
            foreach ($data->combined_credits->cast as $cast) {
                if (isset($cast->media_type) && $cast->media_type === 'tv') {
                    $title = $cast->name ?? null;
                    $originalTitle = $cast->original_name ?? null;
                } else {
                    $title = $cast->title ?? null;
                    $originalTitle = $cast->original_title ?? null;
                }
                $castResults[] = array(
                    'id' => $cast->id ?? null,
                    'title' => $title,
                    'originalTitle' => $originalTitle,
                    'imgPosterPath' => isset($cast->poster_path) ?
                                             $this->config->baseImageUrl . '/' .
                                             $this->config->posterImageSize .
                                             $cast->poster_path : null,
                    'character' => $cast->character ?? null,
                    'creditId' => $cast->credit_id ?? null,
                    'releaseDate' => $cast->release_date ?? null,
                    'mediaType' => $cast->media_type ?? null
                );
            }
        }
        // credits as crew
        $crewResults = array();
        if (isset($data->combined_credits->crew) &&
            is_array($data->combined_credits->crew) &&
            count($data->combined_credits->crew) > 0
           )
        {
            foreach ($data->combined_credits->crew as $crew) {
                if (isset($crew->media_type) && $crew->media_type === 'tv') {
                    $title = $crew->name ?? null;
                    $originalTitle = $crew->original_name ?? null;
                } else {
                    $title = $crew->title ?? null;
                    $originalTitle = $crew->original_title ?? null;
                }
                $type = isset($crew->department) ?
                              lcfirst(str_replace(' ', '', $crew->department)) : 'Uncategorized';
                $crewResults[$type][] = array(
                    'id' => $crew->id ?? null,
                    'title' => $title,
                    'originalTitle' => $originalTitle,
                    'imgPath' => isset($crew->poster_path) ?
                                       $this->config->baseImageUrl . '/' .
                                       $this->config->posterImageSize .
                                       $crew->poster_path : null,
                    'creditId' => $crew->credit_id ?? null,
                    'job' => $crew->job ?? null,
                    'releaseDate' => $crew->release_date ?? null,
                    'mediaType' => $crew->media_type ?? null
                );
            }
        }
        $profileImgPath = isset($data->profile_path) ?
                                $this->config->baseImageUrl . '/' .
                                $this->config->profileImageSize .
                                $data->profile_path : null;
        // results array
        $this->results = array(
            'id' => $data->id ?? null,
            'imdbId' => $data->imdb_id ?? null,
            'wikidataId' => $data->external_ids->wikidata_id ?? null,
            'name' => $data->name ?? null,
            'adult' => $data->adult ?? true,
            'gender' => isset($data->gender) ?
                              $this->genderIdToName($data->gender) : 'Not set / not specified',
            'biography' => $data->biography ?? null,
            'birthday' => $data->birthday ?? null,
            'deathday' => $data->deathday ?? null,
            'homepage' => $data->homepage ?? null,
            'popularity' => $data->popularity ?? 0.0,
            'placeOfBirth' => $data->place_of_birth ?? null,
            'knownForDepartment' => $data->known_for_department ?? null,
            'profileImgPath' => $profileImgPath,
            'alsoKnownAs' => $alsoKnownAsResults,
            'cast' => $castResults,
            'crew' => $crewResults
        );
        return $this->results;
    }

    /**
     * Convert genderID to Gender text
     * @param int $genderId
     * @return string
     */
    public function genderIdToName(int $genderId): string
    {
        $ar = array(
            0 => 'Not set / not specified',
            1 => 'Female',
            2 => 'Male',
            3 => 'Non-binary'
        );
        if (isset($ar[$genderId])) {
            return $ar[$genderId];
        } else {
            return $ar[0];
        }
    }

}
