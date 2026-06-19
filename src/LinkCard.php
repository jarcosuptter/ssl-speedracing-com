<?php

/**
 * Renders a link card with title, description, image, and link.
 */
class LinkCard
{
    /**
     * The URL of the link card.
     *
     * @var string
     */
    private string $url;

    /**
     * The title of the link card.
     *
     * @var string
     */
    private string $title;

    /**
     * The description of the link card.
     *
     * @var string
     */
    private string $description;

    /**
     * The image URL of the link card.
     *
     * @var string
     */
    private string $image;

    /**
     * The domain extracted from the URL.
     *
     * @var string
     */
    private string $domain;

    /**
     * Constructor.
     *
     * @param string $url
     * @param string $title
     * @param string $description
     * @param string $image
     */
    public function __construct(string $url, string $title, string $description, string $image = '')
    {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->image = $image;
        $this->domain = $this->extractDomain($url);
    }

    /**
     * Extract the domain from a URL.
     *
     * @param string $url
     * @return string
     */
    private function extractDomain(string $url): string
    {
        $parsed = parse_url($url);
        return $parsed['host'] ?? '';
    }

    /**
     * Render the link card as an HTML fragment.
     *
     * @return string
     */
    public function render(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8');
        $escapedDescription = htmlspecialchars($this->description, ENT_QUOTES, 'UTF-8');
        $escapedDomain = htmlspecialchars($this->domain, ENT_QUOTES, 'UTF-8');
        $escapedImage = htmlspecialchars($this->image, ENT_QUOTES, 'UTF-8');

        $html = '<div class="link-card">';
        $html .= '<a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer">';

        if ($escapedImage !== '') {
            $html .= '<img src="' . $escapedImage . '" alt="' . $escapedTitle . '" class="link-card-image" />';
        }

        $html .= '<div class="link-card-content">';
        $html .= '<h3 class="link-card-title">' . $escapedTitle . '</h3>';
        $html .= '<p class="link-card-description">' . $escapedDescription . '</p>';
        $html .= '<span class="link-card-domain">' . $escapedDomain . '</span>';
        $html .= '</div>';
        $html .= '</a>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Factory method to create a sample link card.
     *
     * @return self
     */
    public static function createSample(): self
    {
        return new self(
            'https://ssl-speedracing.com',
            '极速赛车',
            '体验极速赛车带来的速度与激情，探索最刺激的赛道。',
            'https://ssl-speedracing.com/images/speed-racing.jpg'
        );
    }
}

/**
 * Render a link card from an associative array.
 *
 * @param array $data
 * @return string
 */
function renderLinkCardFromArray(array $data): string
{
    $url = $data['url'] ?? 'https://ssl-speedracing.com';
    $title = $data['title'] ?? '极速赛车';
    $description = $data['description'] ?? '';
    $image = $data['image'] ?? '';

    $card = new LinkCard($url, $title, $description, $image);
    return $card->render();
}

// Example usage (uncomment to test):
// $card = LinkCard::createSample();
// echo $card->render();
// 
// $customData = [
//     'url' => 'https://ssl-speedracing.com',
//     'title' => '极速赛车',
//     'description' => '极速赛车：速度与激情的完美结合。',
//     'image' => 'https://ssl-speedracing.com/images/logo.png'
// ];
// echo renderLinkCardFromArray($customData);