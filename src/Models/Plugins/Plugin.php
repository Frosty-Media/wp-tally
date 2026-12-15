<?php

declare(strict_types=1);

namespace FrostyMedia\WpTally\Models\Plugins;

use FrostyMedia\WpTally\Models\ErrorTrait;
use TheFrosty\WpUtilities\Models\BaseModel;

/**
 * Class Plugin
 * @package FrostyMedia\WpTally\Models\Plugins
 */
class Plugin extends BaseModel
{

    use ErrorTrait;

    public const string SECTION_NAME = 'name';
    public const string SECTION_SLUG = 'slug';
    public const string SECTION_URL = 'url';
    public const string SECTION_VERSION = 'version';
    public const string SECTION_AUTHOR = 'author';
    public const string SECTION_AUTHOR_PROFILE = 'author_profile';
    public const string SECTION_REQUIRES = 'requires';
    public const string SECTION_TESTED = 'tested';
    public const string SECTION_REQUIRES_PHP = 'requires_php';
    public const string SECTION_REQUIRES_PLUGINS = 'requires_plugins';
    public const string SECTION_RATING = 'rating';
    public const string SECTION_RATINGS = 'ratings';
    public const string SECTION_NUM_RATINGS = 'num_ratings';
    public const string SECTION_SUPPORT_THREADS = 'support_threads';
    public const string SECTION_SUPPORT_THREADS_RESOLVED = 'support_threads_resolved';
    public const string SECTION_ACTIVE_INSTALLS = 'active_installs';
    public const string SECTION_DOWNLOADED = 'downloaded';
    public const string SECTION_LAST_UPDATED = 'last_updated';
    public const string SECTION_ADDED = 'added';
    public const string SECTION_HOMEPAGE = 'homepage';
    public const string SECTION_DOWNLOAD_LINK = 'download_link';
    public const string SECTION_ICONS = 'icons';

    private string $name;

    private string $slug;

    private string $url;

    private string $version;

    private string $author;

    private string $authorProfile;

    private string|false $requires;

    private string|false $tested;

    private string|false $requiresPhp;

    private array $requiresPlugins;

    private float|int $rating;

    private array $ratings;

    private int $numRatings;

    private int $supportThreads;

    private int $activeInstalls;

    private int $downloaded;

    private string $lastUpdated;

    private string $added;

    private string $homepage;

    private string $downloadLink;

    private array $icons;

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;
        return $this;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setUrl(string $url): self
    {
        $this->url = $url;
        return $this;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setVersion(string $version): self
    {
        $this->version = $version;
        return $this;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function setAuthor(string $author): self
    {
        $this->author = $author;
        return $this;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function setAuthorProfile(string $authorProfile): self
    {
        $this->authorProfile = $authorProfile;
        return $this;
    }

    public function getAuthorProfile(): string
    {
        return $this->authorProfile;
    }

    public function setRequires(string|false $requires): self
    {
        $this->requires = $requires;
        return $this;
    }

    public function getRequires(): string|false
    {
        return $this->requires;
    }

    public function setTested(string|false $tested): self
    {
        $this->tested = $tested;
        return $this;
    }

    public function getTested(): string|false
    {
        return $this->tested;
    }

    public function setRequiresPhp(string|false $requiresPhp): self
    {
        $this->requiresPhp = $requiresPhp;
        return $this;
    }

    public function getRequiresPhp(): string|false
    {
        return $this->requiresPhp;
    }

    public function setRequiresPlugins(array $requiresPlugins): self
    {
        $this->requiresPlugins = $requiresPlugins;
        return $this;
    }

    public function getRequiresPlugins(): array
    {
        return $this->requiresPlugins;
    }

    public function setRating(float|int $rating): self
    {
        $this->rating = $rating;
        return $this;
    }

    public function getRating(): float|int
    {
        return $this->rating;
    }

    public function setRatings(array $ratings): self
    {
        $this->ratings = $ratings;
        return $this;
    }

    public function getRatings(): array
    {
        return $this->ratings;
    }

    public function setNumRatings(int $numRatings): self
    {
        $this->numRatings = $numRatings;
        return $this;
    }

    public function getNumRatings(): int
    {
        return $this->numRatings;
    }

    public function setSupportThreads(int $supportThreads): self
    {
        $this->supportThreads = $supportThreads;
        return $this;
    }

    public function getSupportThreads(): int
    {
        return $this->supportThreads;
    }

    public function setActiveInstalls(int $activeInstalls): self
    {
        $this->activeInstalls = $activeInstalls;
        return $this;
    }

    public function getActiveInstalls(): int
    {
        return $this->activeInstalls;
    }

    public function setDownloaded(int $downloaded): self
    {
        $this->downloaded = $downloaded;
        return $this;
    }

    public function getDownloaded(): int
    {
        return $this->downloaded;
    }

    public function setLastUpdated(string $lastUpdated): self
    {
        $this->lastUpdated = $lastUpdated;
        return $this;
    }

    public function getLastUpdated(): string
    {
        return $this->lastUpdated;
    }

    public function setAdded(string $added): self
    {
        $this->added = $added;
        return $this;
    }

    public function getAdded(): string
    {
        return $this->added;
    }

    public function setHomepage(string $homepage): self
    {
        $this->homepage = $homepage;
        return $this;
    }

    public function getHomepage(): string
    {
        return $this->homepage;
    }

    public function setDownloadLink(string $downloadLink): self
    {
        $this->downloadLink = $downloadLink;
        return $this;
    }

    public function getDownloadLink(): string
    {
        return $this->downloadLink;
    }

    public function setIcons(array $icons): self
    {
        $this->icons = $icons;
        return $this;
    }

    public function getIcons(): array
    {
        return $this->icons;
    }

    /**
     * Get serializable fields.
     * @return string[]
     */
    protected function getSerializableFields(): array
    {
        return [
            self::SECTION_NAME,
            self::SECTION_SLUG,
            self::SECTION_URL,
            self::SECTION_VERSION,
            self::SECTION_AUTHOR,
            self::SECTION_AUTHOR_PROFILE,
            self::SECTION_REQUIRES,
            self::SECTION_TESTED,
            self::SECTION_REQUIRES_PHP,
            self::SECTION_REQUIRES_PLUGINS,
            self::SECTION_RATING,
            self::SECTION_RATINGS,
            self::SECTION_NUM_RATINGS,
            self::SECTION_SUPPORT_THREADS,
            self::SECTION_SUPPORT_THREADS_RESOLVED,
            self::SECTION_ACTIVE_INSTALLS,
            self::SECTION_DOWNLOADED,
            self::SECTION_LAST_UPDATED,
            self::SECTION_ADDED,
            self::SECTION_HOMEPAGE,
            self::SECTION_DOWNLOAD_LINK,
            self::SECTION_ICONS,
        ];
    }
}
