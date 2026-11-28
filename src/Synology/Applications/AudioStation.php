<?php

namespace Synology\Applications;

use Synology\Api\Authenticate;
use Synology\Exception;

/**
 * Class AudioStation
 *
 * @package Synology\Applications
 * @deprecated 1.5.4 no longer updated on DSM 7.2.2
 */
class AudioStation extends Authenticate
{
    public const API_SERVICE_NAME = 'AudioStation';
    public const API_VERSION = 2;

    /**
     * Info API setup
     *
     * @param string  $address
     * @param ?int    $port
     * @param ?string $protocol
     * @param ?int    $version @deprecated can vary per api method
     * @param bool    $verifySSL
     */
    public function __construct($address, $port = null, $protocol = null, $version = self::API_VERSION, $verifySSL = false)
    {
        parent::__construct(static::API_SERVICE_NAME, static::API_NAMESPACE, $address, $port, $protocol, $version, $verifySSL);
    }

    /**
     * Return Information about AudioStation
     * - is_manager
     * - version
     * - version_string
     */
    public function getInfo()
    {
        return $this->request('Info', 'AudioStation/info.cgi', 'getinfo', [], 2);
    }

    /**
     * Get a list of objects
     *
     * @param string $type (Album|Composer|Genre|Artist|Folder|Song|Radio|Playlist|RemotePlayer|MediaServer)
     * @param int    $limit
     * @param int    $offset
     * @param string $additional
     *
     * @return array
     *
     * @throws Exception
     */
    public function getObjects($type, $limit = 25, $offset = 0, $additional = 'song_tag,song_audio,song_rating')
    {
        $path = '';
        $path = match ($type) {
            'Album' => 'AudioStation/album.cgi',
            'Composer' => 'AudioStation/composer.cgi',
            'Genre' => 'AudioStation/genre.cgi',
            'Artist' => 'AudioStation/artist.cgi',
            'Folder' => 'AudioStation/folder.cgi',
            'Song' => 'AudioStation/song.cgi',
            'Radio' => 'AudioStation/radio.cgi',
            'Playlist' => 'AudioStation/playlist.cgi',
            'RemotePlayer' => 'AudioStation/remote_player.cgi',
            'MediaServer' => 'AudioStation/media_server.cgi',
            default => throw new Exception('Unknown "' . $type . '" object'),
        };

        return $this->request($type, $path, 'list', ['limit' => $limit, 'offset' => $offset, 'additional' => $additional]);
    }

    /**
     * Get info about an object
     *
     * @param string $type (Folder|Song|Playlist)
     * @param string $id
     *
     * @return array
     *
     * @throws Exception
     */
    public function getObjectInfo($type, $id)
    {
        $path = '';
        $path = match ($type) {
            'Folder' => 'AudioStation/folder.cgi',
            'Song' => 'AudioStation/song.cgi',
            'Playlist' => 'AudioStation/playlist.cgi',
            default => throw new Exception('Unknown "' . $type . '" object'),
        };

        return $this->request($type, $path, 'getinfo', ['id' => $id]);
    }

    /**
     * Get cover of an object
     *
     * @param string $type (Song|Folder)
     * @param string $id
     *
     * @return array
     *
     * @throws Exception
     */
    public function getObjectCover($type, $id)
    {
        $method = '';
        $method = match ($type) {
            'Song' => 'getsongcover',
            'Folder' => 'getfoldercover',
            default => throw new Exception('Unknown "' . $type . '" object'),
        };

        return $this->request('Cover', 'AudioStation/cover.cgi', $method, ['id' => $id]);
    }

    /**
     * Search for Movie|TVShow|TVShowEpisode|HomeVideo|TVRecording|Collection
     *
     * @param string     $name
     * @param int|number $limit
     * @param int|number $offset
     * @param string     $sortBy        (title|original_available)
     * @param string     $sortDirection (asc|desc)
     *
     * @return array
     */
    public function searchSong($name, $limit = 25, $offset = 0, $sortBy = 'title', $sortDirection = 'asc')
    {
        return $this->request('Song', 'AudioStation/song.cgi', 'search', [
            'title'          => $name,
            'limit'          => $limit,
            'offset'         => $offset,
            'sort_by'        => $sortBy,
            'sort_direction' => $sortDirection,
        ]);
    }

    /**
     * List Albums of an Artist
     *
     * @param string $artist
     * @param number $limit
     * @param string $sortBy        (name, ...)
     * @param string $sortDirection (asc|desc)
     *
     * @return array
     */
    public function listAlbumsOfArtist($artist, $limit = -1, $sortBy = 'name', $sortDirection = 'ASC')
    {
        return $this->request('Album', 'AudioStation/album.cgi', 'list', [
            'artist'         => $artist,
            'limit'          => $limit,
            'sort_by'        => $sortBy,
            'sort_direction' => $sortDirection,
        ], 2, 'post');
    }

    /**
     * List Song objects in an Album
     *
     * @param string $artist
     * @param string $album
     * @param number $limit
     * @param string $sortBy        (track, ...)
     * @param string $sortDirection (asc|desc)
     * @param string $additional    (song_tag, song_audio, song_rating)
     *
     * @return array
     */
    public function listSongsInAlbum($artist, $album, $limit = -1, $sortBy = 'track', $sortDirection = 'ASC', $additional = 'song_tag,song_audio,song_rating')
    {
        return $this->request('Song', 'AudioStation/song.cgi', 'search', [
            'album'          => $album,
            'album_artist'   => $artist,
            'limit'          => $limit,
            'sort_by'        => $sortBy,
            'sort_direction' => $sortDirection,
            'additional'     => $additional,
        ], 2, 'post');
    }

    public function stream($id)
    {
        return $this->request('Stream', 'AudioStation/stream.cgi', 'stream', [
            'id' => $id,
        ], 2, 'get');
    }
}
