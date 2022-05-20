<?php declare(strict_types=1);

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
