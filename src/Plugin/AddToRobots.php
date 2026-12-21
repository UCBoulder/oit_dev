<?php

namespace Drupal\oit_dev\Plugin;

/**
 * Create file to add to robots.txt.
 *
 * Archived news and old service alerts are not listed here. They are kept out
 * of search results by the noindex tag added in the oit module, which search
 * engines can only see if the pages stay crawlable.
 */
class AddToRobots {

  /**
   * Writes the OIT specific rules that are appended to robots.txt.
   */
  public function __construct() {
    $disallow_string = "# Paths OIT\n";
    $disallow_string .= "Disallow: /taxonomy/term/*\n";
    $disallow_string .= "Disallow: /category/*\n";
    $disallow_string .= "Disallow: /node?page=*\n";
    // Only block filtered/paged search URLs. The bare search pages must stay
    // crawlable so search engines can see their noindex tag.
    $disallow_string .= "Disallow: /services/search?\n";
    $disallow_string .= "Disallow: /tutorial/search?\n";

    file_put_contents('../robo/assets/robots.append.txt', $disallow_string);
  }

}
