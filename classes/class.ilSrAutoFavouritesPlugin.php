<?php

/* Copyright (c) 1998-2009 ILIAS open source, Extended GPL, see https://github.com/ILIAS-eLearning/ILIAS/tree/trunk/docs/LICENSE */

require_once __DIR__ . "/../vendor/autoload.php";

/**
 * Class ilSrAutoFavouritesPlugin
 * @author Fabian Schmid <fs@studer-raimann.ch>
 */
class ilSrAutoFavouritesPlugin extends ilEventHookPlugin
{

    const PLUGIN_ID = "srautofav";
    const PLUGIN_NAME = "SrAutoFavourites";
    const PLUGIN_CLASS_NAME = self::class;
    /**
     * @var self|null
     */
    protected static $instance = null;

    /**
     * @return self
     */
    public static function getInstance() : self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * ilGlobalScreenDemoPlugin constructor
     */
    public function __construct()
    {
        parent::__construct();

        global $DIC;
//        $this->provider_collection->setMainBarProvider(new MainBarProvider($DIC, $this));
    }

    /**
     * @return string
     */
    public function getPluginName() : string
    {
        return self::PLUGIN_NAME;
    }

    /**
     * @param string $a_component
     * @param string $a_event
     * @param array  $a_parameter
     */
    public function handleEvent(/*string*/
        $a_component, /*string*/
        $a_event,/*array*/
        $a_parameter
    )/*: void*/
    {
        /* if ($a_component === "Services/Object" && $a_event === "create") {
             $counter = (int) ilSession::get('xdemo_created_objects');
             $counter++;
             ilSession::set('xdemo_created_objects', $counter);
         }*/
    }
}
