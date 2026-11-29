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
 * A tv serie on TMDb API
 * @author ed (github user: duck7000)
 */
class Tv extends MdbBase
{

    protected array $results = array();

    /**
     * @param int $id TMDb id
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
     * Fetch tv series data of a TMDb ID
     * @return array
     */
    public function fetchTvData(): array
    {
        // Data request
        $data = $this->api->doLookup($this->tmdbID, "tv");
        if (empty($data) || empty((array) $data)) {
            return $this->results;
        }
        // genres
        $genres = array();
        if (isset($data->genres) &&
            is_array($data->genres) &&
            count($data->genres) > 0
           )
        {
            foreach ($data->genres as $genreObject) {
                $genres[] = array(
                    'id' => $genreObject->id ?? null,
                    'name' => $genreObject->name ?? null
                );
            }
        }
        // origin country
        $originCountry = array();
        if (isset($data->origin_country) &&
            is_array($data->origin_country) &&
            count($data->origin_country) > 0
           )
        {
            foreach ($data->origin_country as $country) {
                if (!empty($country)) {
                    $originCountry[] = $this->countryCodeToName($country);
                }
            }
        }
        // created by
        $createdBy = array();
        if (isset($data->created_by) &&
            is_array($data->created_by) &&
            count($data->created_by) > 0
           )
        {
            foreach ($data->created_by as $person) {
                $createdBy[] = array(
                    'id' => isset($person->id) ?
                                  $person->id : null,
                    'name' => $person->name ?? null
                );
            }
        }
        // production companies
        $productionCompanies = array();
        if (isset($data->production_companies) &&
            is_array($data->production_companies) &&
            count($data->production_companies) > 0
           )
        {
            foreach ($data->production_companies as $companyObject) {
                $productionCompanies[] = array(
                    'id' => $companyObject->id ?? null,
                    'name' => $companyObject->name ?? null,
                    'originCountry' => $companyObject->origin_country ?? null,
                    'LogoImgPath' => isset($companyObject->logo_path) ?
                                           $this->config->baseImageUrl . '/' .
                                           $this->config->logoImageSize .
                                           $companyObject->logo_path : null
                );
            }
        }
        // production countries
        $productionCountries = array();
        if (isset($data->production_countries) &&
            is_array($data->production_countries) &&
            count($data->production_countries) > 0
           )
        {
            foreach ($data->production_countries as $productionCountryObject) {
                $productionCountries[] = array(
                    'iso3166' => $productionCountryObject->iso_3166_1 ?? null,
                    'name' => $productionCountryObject->name ?? null
                );
            }
        }
        // spoken languages
        $spokenLanguages = array();
        if (isset($data->spoken_languages) &&
            is_array($data->spoken_languages) &&
            count($data->spoken_languages) > 0
           )
        {
            foreach ($data->spoken_languages as $spokenLanguagesObject) {
                $spokenLanguages[] = array(
                    'iso639' => $spokenLanguagesObject->iso_639_1 ?? null,
                    'name' => $spokenLanguagesObject->name ?? null,
                    'englishName' => $spokenLanguagesObject->english_name ?? null
                );
            }
        }
        // alternative titles (also known as)
        $alternativeTitles = array();
        if (isset($data->alternative_titles->results) &&
            is_array($data->alternative_titles->results) &&
            count($data->alternative_titles->results) > 0
           )
        {
            foreach ($data->alternative_titles->results as $alternativeTitlesObject) {
                $alternativeTitles[] = array(
                    'iso3166' => $alternativeTitlesObject->iso_3166_1 ?? null,
                    'countryName' => $this->countryCodeToName($alternativeTitlesObject->iso_3166_1),
                    'title' => $alternativeTitlesObject->title ?? null,
                    'type' => $alternativeTitlesObject->type ?? null
                );
            }
        }
        // images
        $images = array();
        if (isset($data->images)) {
            $imagesArray = (array) $data->images;
            foreach ($imagesArray as $indexKey => $imageData) {
                foreach ($imageData as $imageItem) {
                    $images[$indexKey][] = array(
                        'imgPath' => isset($imageItem->file_path) ?
                                           $this->config->baseImageUrl . '/' .
                                           $this->config->backdropImageSize .
                                           $imageItem->file_path : null,
                        'height' => $imageItem->height ?? null,
                        'width' => $imageItem->width ?? null,
                        'aspectRatio' => $imageItem->aspect_ratio ?? null
                    );
                }
            }
        }
        // keywords
        $keywords = array();
        if (isset($data->keywords->results) &&
            is_array($data->keywords->results) &&
            count($data->keywords->results) > 0
           )
        {
            foreach ($data->keywords->results as $keyword) {
                $keywords[] = array(
                    'id' => $keyword->id ?? null,
                    'name' => $keyword->name ?? null
                );
            }
        }
        // videos
        $videosResults = array();
        if (isset($data->videos->results) &&
            is_array($data->videos->results) &&
            count($data->videos->results) > 0
           )
        {
            foreach ($data->videos->results as $video) {
                $type = isset($video->type) ?
                              str_replace(' ', '', $video->type) : 'Uncategorized';
                $videosResults[$type][] = array(
                    'tmdbVideoId' => $video->id ?? null,
                    'name' => $video->name ?? null,
                    'key' => $video->key ?? null,
                    'site' => $video->site ?? null,
                    'size' => $video->size ?? null,
                    'official' => $video->official ?? false
                );
            }
        }
        // recommendations
        $recommendations = array();
        if (isset($data->recommendations->results) &&
            is_array($data->recommendations->results) &&
            count($data->recommendations->results) > 0
           )
        {
            foreach ($data->recommendations->results as $recommendation) {
                $recommendations[] = array(
                    'id' => $recommendation->id ?? null,
                    'title' => $recommendation->name ?? null,
                    'originalTitle' => $recommendation->original_name ?? null,
                    'firstAirDate' => $recommendation->first_air_date ?? null,
                    'overview' => $recommendation->overview ?? null,
                    'mediaType' => $recommendation->media_type ?? null,
                    'voteAverage' => $recommendation->vote_average ?? null,
                    'imgPath' => isset($recommendation->poster_path) ?
                                       $this->config->baseImageUrl . '/' .
                                       $this->config->posterImageSize .
                                       $recommendation->poster_path : null
                );
            }
        }
        // cast
        $castResults = array();
        if (isset($data->aggregate_credits->cast) &&
            is_array($data->aggregate_credits->cast) &&
            count($data->aggregate_credits->cast) > 0
           )
        {
            foreach ($data->aggregate_credits->cast as $cast) {
                $roles = array();
                if (isset($cast->roles) &&
                    is_array($cast->roles) &&
                    count($cast->roles) > 0
                   )
                {
                    foreach ($cast->roles as $role) {
                        $roles[] = array(
                            'character' => $role->character ?? null,
                            'creditId' => $role->credit_id ?? null,
                            'episodeCount' => $role->episode_count ?? null
                        );
                    }
                }
                $castResults[] = array(
                    'id' => $cast->id ?? null,
                    'name' => $cast->name ?? null,
                    'originalName' => $cast->original_name ?? null,
                    'imgPath' => isset($cast->profile_path) ?
                                       $this->config->baseImageUrl . '/' .
                                       $this->config->profileImageSize .
                                       $cast->profile_path : null,
                    'roles' => $roles
                );
            }
        }
        // crew
        $crewResults = array();
        if (isset($data->aggregate_credits->crew) &&
            is_array($data->aggregate_credits->crew) &&
            count($data->aggregate_credits->crew) > 0
           )
        {
            foreach ($data->aggregate_credits->crew as $crew) {
                $type = isset($crew->department) ?
                              lcfirst(str_replace(' ', '', $crew->department)) : 'Uncategorized';
                $jobs = array();
                if (isset($crew->jobs) &&
                    is_array($crew->jobs) &&
                    count($crew->jobs) > 0
                   )
                {
                    foreach ($crew->jobs as $job) {
                        $jobs[] = array(
                            'job' => $job->job ?? null,
                            'creditId' => $job->credit_id ?? null,
                            'episodeCount' => $job->episode_count ?? null
                        );
                    }
                }
                $crewResults[$type][] = array(
                    'id' => $crew->id ?? null,
                    'name' => $crew->name ?? null,
                    'originalName' => $crew->original_name ?? null,
                    'imgPath' => isset($crew->profile_path) ?
                                       $this->config->baseImageUrl . '/' .
                                       $this->config->profileImageSize .
                                       $crew->profile_path : null,
                    'jobs' => $jobs
                );
            }
        }
        // networks
        $networksResults = array();
        if (isset($data->networks) &&
            is_array($data->networks) &&
            count($data->networks) > 0
           )
        {
            foreach ($data->networks as $network) {
                $networksResults[] = array(
                    'id' => $network->id ?? null,
                    'name' => $network->name ?? null,
                    'imgLogoPath' => isset($network->logo_path) ?
                                           $this->config->baseImageUrl . '/' .
                                           $this->config->logoImageSize .
                                           $network->logo_path : null
                );
            }
        }
        // Seasons, info about each season
        $seasonsResults = array();
        if (isset($data->seasons) &&
            is_array($data->seasons) &&
            count($data->seasons) > 0
           )
        {
            foreach ($data->seasons as $key => $seasonsObject) {
                $seasonsResults[$key + 1] = array(
                    'id' => $seasonsObject->id ?? null,
                    'name' => $seasonsObject->name ?? null,
                    'overview' => $seasonsObject->overview ?? null,
                    'airdate' => $seasonsObject->air_date ?? null,
                    'seasonNumber' => $seasonsObject->season_number ?? null,
                    'episodeCount' => $seasonsObject->episode_count ?? null,
                    'voteAverage' => $seasonsObject->vote_average ?? null,
                    'posterImgPath' => isset($seasonsObject->poster_path) ?
                                             $this->config->baseImageUrl . '/' .
                                             $this->config->posterImageSize .
                                             $seasonsObject->poster_path : null
                );
            }
        }
        // seasons and episodes
        $seasonsEpisodes = array();
        $totalSeasons = $data->number_of_seasons ?? 0;
        if ($totalSeasons > 0) {
            $seasonsData = $this->api->setCacheSeasons($this->tmdbID, $totalSeasons);
            if (!empty($seasonsData) || !empty((array) $seasonsData)) {
                $seasonCounter = 1;
                while ($seasonCounter <= $totalSeasons) {
                    if (isset($seasonsData->{"season/$seasonCounter"}->episodes) &&
                        is_array($seasonsData->{"season/$seasonCounter"}->episodes) &&
                        count($seasonsData->{"season/$seasonCounter"}->episodes) > 0
                       )
                    {
                        foreach ($seasonsData->{"season/$seasonCounter"}->episodes as $episode) {
                            $seasonsEpisodes[$seasonCounter][$episode->episode_number] = array(
                                'id' => $episode->id ?? null,
                                'name' => $episode->name ?? null,
                                'airdate' => $episode->air_date ?? null,
                                'overview' => $episode->overview ?? null,
                                'runtime' => $episode->runtime ?? null,
                                'seasonNumber' => $episode->season_number ?? null,
                                'episodeNumber' => $episode->episode_number ?? null,
                                'imgStillPath' => isset($episode->still_path) ?
                                                        $this->config->baseImageUrl . '/' .
                                                        $this->config->stillImageSize .
                                                        $episode->still_path : null
                            );
                        }
                    }
                    $seasonCounter++;
                }
            }
        }
        // Watch providers for this movie
        $watchProviders = array();
        if (!empty($data->{"watch/providers"}->results)) {
            $watchProviderResults = (array) $data->{"watch/providers"}->results;
            foreach ($watchProviderResults as $watchindexKey => $providerItems) {
                $providerItems = (array) $providerItems;
                unset($providerItems["link"]);
                foreach ($providerItems as $itemsKey => $provider) {
                    foreach ($provider as $providerData) {
                        $watchProviders[$watchindexKey][$itemsKey][] = array(
                            'providerId' => $providerData->provider_id ?? null,
                            'providerName' => $providerData->provider_name ?? null,
                            'imgLogoPath' => isset($providerData->logo_path) ?
                                                   $this->config->baseImageUrl . '/' .
                                                   $this->config->logoImageSize .
                                                   $providerData->logo_path : null
                        );
                    }
                }
            }
        }
        // reviews
        $reviews = array();
        if (isset($data->reviews->results) &&
            is_array($data->reviews->results) &&
            count($data->reviews->results) > 0
           )
        {
            foreach ($data->reviews->results as $reviewObject) {
                $reviews[] = array(
                    'id' => $reviewObject->id ?? null,
                    'author' => $reviewObject->author ?? null,
                    'content' => $reviewObject->content ?? null
                );
            }
        }
        // content ratings
        $contentRatings = array();
        if (isset($data->content_ratings->results) &&
            is_array($data->content_ratings->results) &&
            count($data->content_ratings->results) > 0
           )
        {
            foreach ($data->content_ratings->results as $contentRatingsObject) {
                $descriptionResults = array();
                if (isset($contentRatingsObject->descriptors) &&
                    is_array($contentRatingsObject->descriptors) &&
                    count($contentRatingsObject->descriptors) > 0
                   )
                {
                    foreach ($contentRatingsObject->descriptors as $description) {
                        if (!empty($description)) {
                            $descriptionResults[] = $description;
                        }
                    }
                }
                $contentRatings[] = array(
                    'iso3166' => $contentRatingsObject->iso_3166_1 ?? null,
                    'countryName' => isset($contentRatingsObject->iso_3166_1) ?
                                           $this->countryCodeToName($contentRatingsObject->iso_3166_1) : null,
                    'rating' => $contentRatingsObject->rating ?? null,
                    'descriptors' => $descriptionResults
                );
            }
        }

        $posterImgPath = isset($data->poster_path) ?
                               $this->config->baseImageUrl . '/' .
                               $this->config->posterImageSize .
                               $data->poster_path : null;
        // results array
        $this->results = array(
            'id' => $data->id ?? null,
            'imdbId' => $data->external_ids->imdb_id ?? null,
            'wikidataId' => $data->external_ids->wikidata_id ?? null,
            'tvdbId' => $data->external_ids->tvdb_id ?? null,
            'name' => $data->name ?? null,
            'originalName' => $data->original_name ?? null,
            'overview' => $data->overview ?? null,
            'originalLanguage' => $data->original_language ?? null,
            'firstAirDate' => $data->first_air_date ?? null,
            'lastAirDate' => $data->last_air_date ?? null,
            'totalSeasons' => $data->number_of_seasons ?? 0,
            'totalEpisodes' => $data->number_of_episodes ?? 0,
            'tagline' => $data->tagline ?? null,
            'originCountry' => $originCountry,
            'createdBy' => $createdBy,
            'spokenLanguages' => $spokenLanguages,
            'genres' => $genres,
            'type' => $data->type ?? null,
            'status' => $data->status ?? null,
            'adult' => $data->adult ?? true,
            'inProduction' => $data->in_production ?? false,
            'homepage' => $data->homepage ?? null,
            'popularity' => $data->popularity ?? 0.0,
            'voteCount' => $data->vote_count ?? 0,
            'voteAverage' => $data->vote_average ?? 0.0,
            'contentRatings' => $contentRatings,
            'posterImgPath' => $posterImgPath,
            'productionCompanies' => $productionCompanies,
            'productionCountries' => $productionCountries,
            'alternativeTitles' => $alternativeTitles,
            'images' => $images,
            'videos' => $videosResults,
            'keywords' => $keywords,
            'recommendations' => $recommendations,
            'cast' => $castResults,
            'crew' => $crewResults,
            'networks' => $networksResults,
            'seasons' => $seasonsResults,
            'seasonsEpisodes' => $seasonsEpisodes,
            'watchProviders' => $watchProviders,
            'reviews' => $reviews
        );
        return $this->results;
    }

}
