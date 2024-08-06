<?php /*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
trait ilSrAutoFavouritesConfigHelper
{
    protected function getConfig(string $identifier) : ilSrAutoFavouritesConfigRecord
    {
        $config = ilSrAutoFavouritesConfigRecord::find($identifier);
        if (null === $config) {
            $config = new ilSrAutoFavouritesConfigRecord();
            $config->setIdentifier($identifier);
        }

        return $config;
    }
}
