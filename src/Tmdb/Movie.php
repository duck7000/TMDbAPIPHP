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
 * A movie title on TMDb API
 * @author ed (github user: duck7000)
 */
class Movie extends MdbBase
{

    protected $results = array();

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
     * Fetch movie data of a TMDb ID
     * @see wikipages for details
     * @return array
     */
    public function fetchMovieData(): array
    {
        // Data request
        $data = $this->api->doLookup($this->tmdbID, "movie");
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
        if (isset($data->alternative_titles->titles) &&
            is_array($data->alternative_titles->titles) &&
            count($data->alternative_titles->titles) > 0
           )
        {
            foreach ($data->alternative_titles->titles as $alternativeTitlesObject) {
                $alternativeTitles[] = array(
                    'iso3166' => $alternativeTitlesObject->iso_3166_1 ?? null,
                    'countryName' => isset($alternativeTitlesObject->iso_3166_1) ?
                                           $this->countryCodeToName($alternativeTitlesObject->iso_3166_1) : null,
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
        if (isset($data->keywords->keywords) &&
            is_array($data->keywords->keywords) &&
            count($data->keywords->keywords) > 0
           )
        {
            foreach ($data->keywords->keywords as $keyword) {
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
                    'title' => $recommendation->title ?? null,
                    'originalTitle' => $recommendation->original_title ?? null,
                    'releaseDate' => $recommendation->release_date ?? null,
                    'voteAverage' => $recommendation->vote_average ?? 0.0,
                    'imgPath' => isset($recommendation->poster_path) ?
                                       $this->config->baseImageUrl . '/' .
                                       $this->config->posterImageSize .
                                       $recommendation->poster_path : null
                );
            }
        }
        // cast
        $castResults = array();
        if (isset($data->credits->cast) &&
            is_array($data->credits->cast) &&
            count($data->credits->cast) > 0
           )
        {
            foreach ($data->credits->cast as $cast) {
                $castResults[] = array(
                    'id' => $cast->id ?? null,
                    'name' => $cast->name ?? null,
                    'originalName' => $cast->original_name ?? null,
                    'imgPath' => isset($cast->profile_path) ?
                                       $this->config->baseImageUrl . '/' .
                                       $this->config->profileImageSize .
                                       $cast->profile_path : null,
                    'character' => $cast->character ?? null,
                    'castId' => $cast->cast_id ?? null,
                    'creditId' => $cast->credit_id ?? null,
                    'order' => $cast->order ?? null
                );
            }
        }
        // crew
        $crewResults = array();
        if (isset($data->credits->crew) &&
            is_array($data->credits->crew) &&
            count($data->credits->crew) > 0
           )
        {
            foreach ($data->credits->crew as $crew) {
                $type = isset($crew->department) ?
                              lcfirst(str_replace(' ', '', $crew->department)) : 'Uncategorized';
                $crewResults[$type][] = array(
                    'id' => $crew->id ?? null,
                    'name' => $crew->name ?? null,
                    'originalName' => $crew->original_name ?? null,
                    'imgPath' => isset($crew->profile_path) ?
                                       $this->config->baseImageUrl . '/' .
                                       $this->config->profileImageSize .
                                       $crew->profile_path : null,
                    'creditId' => $crew->credit_id ?? null,
                    'job' => $crew->job ?? null
                );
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
        // release dates (includes certifications)
        $releaseDates = array();
        if (isset($data->release_dates->results) &&
            is_array($data->release_dates->results) &&
            count($data->release_dates->results) > 0
           )
        {
            foreach ($data->release_dates->results as $releaseDatesObject) {
                $releaseDatesResults = array();
                if (isset($releaseDatesObject->release_dates) &&
                    is_array($releaseDatesObject->release_dates) &&
                    count($releaseDatesObject->release_dates) > 0
                   )
                {
                if(empty($releaseDatesObject->release_dates[0]->certification)) {
                    continue;
                }
                    foreach ($releaseDatesObject->release_dates as $release) {
                        $descriptionResults = array();
                        if (isset($release->descriptors) &&
                            is_array($release->descriptors) &&
                            count($release->descriptors) > 0
                           )
                        {
                            foreach ($release->descriptors as $description) {
                                if (!empty($description)) {
                                    $descriptionResults[] = $description;
                                }
                            }
                        }
                        $releaseDatesResults[] = array(
                            'certification' => $release->certification ?? null,
                            'note' => $release->note ?? null,
                            'type' => isset($release->type) ?
                                            $this->typeIdToName($release->type) : 'Not set / not specified',
                            'releaseDate' => isset($release->release_date) ?
                                                   date("Y-m-d", strtotime($release->release_date)) : null,
                            'descriptors' => $descriptionResults,
                            'iso639' => $release->iso_639_1 ?? null
                        );
                    }
                }
                $releaseDates[] = array(
                    'iso3166' => $releaseDatesObject->iso_3166_1 ?? null,
                    'countryName' => $this->countryCodeToName($releaseDatesObject->iso_3166_1),
                    'releaseDates' => $releaseDatesResults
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
            'imdbId' => $data->imdb_id ?? null,
            'wikidataId' => $data->external_ids->wikidata_id ?? null,
            'title' => $data->title ?? null,
            'originalTitle' => $data->original_title ?? null,
            'overview' => $data->overview ?? null,
            'originalLanguage' => $data->original_language ?? null,
            'releaseDate' => $data->release_date ?? null,
            'releaseDates' => $releaseDates,
            'runtime' => $data->runtime ?? null,
            'tagline' => $data->tagline ?? null,
            'originCountry' => $originCountry,
            'spokenLanguages' => $spokenLanguages,
            'genres' => $genres,
            'status' => $data->status ?? null,
            'adult' => $data->adult ?? true,
            'revenue' => $data->revenue ?? null,
            'budget' => $data->budget ?? null,
            'homepage' => $data->homepage ?? null,
            'popularity' => $data->popularity ?? 0.0,
            'voteCount' => $data->vote_count ?? 0,
            'voteAverage' => $data->vote_average ?? 0.0,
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
            'watchProviders' => $watchProviders,
            'reviews' => $reviews
        );
        return $this->results;
    }

    /**
     * Convert Id to name text for release dates type field
     * @param int $typeId
     * @return string
     */
    private function typeIdToName(int $typeId): string
    {
        $ar = array(
            '0' => 'Not set / not specified',
            '1' => 'Premiere',
            '2' => 'Theatrical (limited)',
            '3' => 'Theatrical',
            '4' => 'Digital',
            '5' => 'Physical',
            '6' => 'Tv'
        );
        if (isset($ar[$typeId])) {
            return $ar[$typeId];
        } else {
            return $ar[0];
        }
    }

}
