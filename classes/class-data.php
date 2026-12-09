<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

use Embed\Embed;
use Embed\Http\CurlClient;
use Embed\Http\Crawler;

/**
 * Mai Post Preview data fetcher.
 */
class Mai_Post_Preview_Data {
	protected $urls;

	/**
	 * Constructs the class.
	 *
	 * @param array|string $urls The url or urls to check asynchronously.
	 */
	function __construct( $urls ) {
		$this->urls = $urls;
	}

	/**
	 * Gets data from urls.
	 * This is slow and should be cached and pre-fetched if possible.
	 *
	 * @since 0.1.0
	 *
	 * @return array
	 */
	function get_data() {
		if ( is_array( $this->urls ) ) {
			return $this->get_data_from_urls();
		}

		return $this->get_data_from_url();
	}

	/**
	 * Gets data from an array of urls asynchronously.
	 * Uses cached data where it exists and fetches and caches the rest.
	 *
	 * @since 0.1.0
	 *
	 * @return array
	 */
	function get_data_from_urls() {
		$data  = [];
		$fetch = [];

		// Use cached data where we have it, and only fetch the rest.
		foreach ( $this->urls as $url ) {
			$cached = maipp_get_transient( $url );

			if ( false !== $cached ) {
				$data[ $url ] = $cached;
				continue;
			}

			$fetch[] = $url;
		}

		if ( ! $fetch ) {
			return $data;
		}

		$client  = $this->get_client();
		$embed   = new Embed( new Crawler( $client ) );
		$allowed = [];

		// Check each URL against embed's URL policy first, so a blocked one can't fail the whole batch.
		foreach ( $fetch as $url ) {
			try {
				$client->getUrlPolicy()->validate( $embed->getCrawler()->createRequest( 'GET', $url ) );
				$allowed[] = $url;
			} catch ( \Throwable $e ) {
				$data[ $url ] = [];
				maipp_set_transient( $url, [] );
			}
		}

		// Fetch the rest in one parallel batch. If it still fails, they all get the fallback, uncached so the next view tries again.
		try {
			$infos  = $allowed ? $embed->getMulti( ...$allowed ) : [];
			$failed = false;
		} catch ( \Throwable $e ) {
			$infos  = [];
			$failed = true;
		}

		foreach ( $allowed as $index => $url ) {
			$info   = $infos[ $index ] ?? null;
			$values = [];

			// If no errors, get data.
			if ( $info && 200 === $info->getResponse()->getStatusCode() ) {
				$values = $this->data_from_info( $info, $url );
			}

			$data[ $url ] = $values;

			if ( ! $failed ) {
				maipp_set_transient( $url, $values );
			}
		}

		return $data;
	}

	/**
	 * Gets a curl client whose network errors come back as failed responses instead of exceptions.
	 *
	 * @since 0.4.0
	 *
	 * @return CurlClient
	 */
	function get_client() {
		$client = new CurlClient();
		$client->setSettings( [ 'ignored_errors' => true ] );

		return $client;
	}

	/**
	 * Gets data from a single url.
	 * Checks/updates cache.
	 *
	 * @since 0.1.0
	 *
	 * @return array
	 */
	function get_data_from_url() {
		// Check transient.
		if ( false === ( $data = maipp_get_transient( $this->urls ) ) ) {
			$data  = [];
			$info = ( new Embed( new Crawler( $this->get_client() ) ) )->get( $this->urls );

			// If no error, get data.
			if ( $info && 200 === $info->getResponse()->getStatusCode() ) {
				$data = $this->data_from_info( $info, $this->urls );
			}

			// Store in cache.
			maipp_set_transient( $this->urls, $data );
		}

		return $data;
	}

	/**
	 * Gets preview data from Embed info.
	 *
	 * @since 0.1.0
	 *
	 * @param object $info Embed info data.
	 * @param string $url  The URL the info was fetched from.
	 *
	 * @return array
	 */
	function data_from_info( $info, $url ) {
		// Initial data.
		$metas = $info->getMetas();

		// Vars.
		$image = $metas->url( 'og:image' );
		$title = $metas->str( 'og:title' );
		$desc  = $metas->str( 'og:description' );

 		// Fallbacks.
		$host  = (string) parse_url( $url, PHP_URL_HOST );
		$host  = preg_replace( '/^www\./', '', (string) $host );
		$image = $info->image;
		$image = $image ? $image->__toString() : '';
		$image = $image ?: $metas->url( 'twitter:image' );
		$title = $title ?: $metas->str( 'twitter:title' );
		$title = $title ?: (string) $info->title;
		$desc  = $desc ?: $metas->html( 'description' );
		$desc  = $desc ?: $metas->html( 'twitter:description' );
		$desc  = $desc ?: (string) $info->description;
		$desc  = rtrim( (string) $desc, '.' ) . '...';

		$data = [
			'url'   => $url,
			'image' => $image,
			'host'  => $host,
			'title' => $title,
			'desc'  => $desc,
		];

		return $data;
	}
}
