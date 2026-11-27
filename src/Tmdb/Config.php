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

/**
 * Configuration class for TMDbAPIPHP
 * @author ed (github user: duck7000)
 */
class Config
{

    #========================================================[ Cache options]===
    /**
     * Directory to store cached pages. This must be writable by the web
     * server. It doesn't need to be under documentroot.
     * @var string
     */
    public string $cacheDir = './cache/';

    /**
     * Use cached pages if available?
     * @var bool
     */
    public bool $cacheUse = false;

    /**
     * Store the pages retrieved for later use?
     * @var bool
     */
    public bool $cacheStore = false;

    /**
     * Use zip compression for caching the retrieved html-files?
     * @see $converttozip if you're changing from false to true
     * @var bool
     */
    public bool $cacheUseZip = false;

    /**
     * Convert non-zip cache-files to zip
     * You might want to use this if you weren't gzipping your cache files, but now are. They will be rewritten when they're used
     * @var bool
     */
    public bool $cacheConvertZip = false;

    /**
     * Cache expiration time - cached pages older than this value (in seconds) will
     * be automatically deleted.
     * If 0 cached pages will never expire
     * @var int
     */
    public int $cacheExpire = 604800;
    
    /**
     * TMDb API base url
     * @var string
     */
    public string $apiUrl = 'https://api.themoviedb.org';

    /**
     * TMDb API version
     * @var string
     */
    public string $apiVersion = '3';

 /**
     * TMDb API bearer token (NOT API key!)
     * @var string
     */
    public string $apiToken = '';

    /**
     * TMDb API base image url
     * @var string
     */
    public string $baseImageUrl = 'https://image.tmdb.org/t/p';

    /**
     * TMDb API poster image size, default: w185
     * Possible values:
     *      original (orginal size, can be huge!)
     *      w92, w154, w185, w342, w500, w780 (w = width)
     * @var string
     */
    public string $posterImageSize = 'w185';

    /**
     * TMDb API person profile image size, default: w185
     * Possible values:
     *      original (orginal size, can be huge!)
     *      w45, w185, h632 (w = width, h= height)
     * @var string
     */
    public string $profileImageSize = 'w185';

    /**
     * TMDb API company logo image size, default: w92
     * Possible values:
     *      original (orginal size, can be huge!)
     *      w45, w92, w154, w185, w300, w500 (w = width)
     * @var string
     */
    public string $logoImageSize = 'w92';

    /**
     * TMDb API backdrop image size, default: w300
     * Possible values:
     *      original (orginal size, can be huge!)
     *      w300, w780, w1280 (w = width)
     * @var string
     */
    public string $backdropImageSize = 'w300';

    /**
     * TMDb API still image size, default: w185
     * Possible values:
     *      original (orginal size, can be huge!)
     *      w92, w185, w300 (w = width)
     * @var string
     */
    public string $stillImageSize = 'w185';

    // Debug config
    /**
     * Debug mode true or false
     * @var bool
     */
    public bool $debug = false;

    /**
     * Throw Exception if something goes wrong with the api call
     * True: throws Exception, false: returns empty object
     * @var bool
     */
    public bool $throwHttpExceptions = false;

    /**
     * Set curlopt_timout (in seconds), this is the time out if curl has a connection problem
     * @var int
     */
    public int $curloptTimeout = 30;

}
