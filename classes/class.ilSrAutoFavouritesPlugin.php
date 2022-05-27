<?php declare(strict_types=1);

require_once __DIR__ . "/../vendor/autoload.php";

/**
 * Class ilSrAutoFavouritesPlugin
 * @author Fabian Schmid <fs@studer-raimann.ch>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrAutoFavouritesPlugin extends ilEventHookPlugin
{
    use ilSrAutoFavouritesConfigHelper;

    public const PLUGIN_ID = "srautofav";
    public const PLUGIN_NAME = "SrAutoFavourites";
    public const PLUGIN_CLASS_NAME = self::class;

    /**
     * @var self|null
     */
    protected static $instance = null;
    /**
     * @var array
     */
    protected $considered_objects = [];
    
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
    
    public function __construct()
    {
        parent::__construct();
        $this->considered_objects = $this->getConfig(ilSrAutoFavouritesConfigRecord::CNF_OBJECT_TYPES)
                                         ->getValue() ?? [];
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
    public function handleEvent(
        $a_component,
        $a_event,
        $a_parameter
    ) : void {

        // whenever a participant is added to one of the configured object-types,
        // the object will automatically be added to their favourites.
        if ($a_event === 'addParticipant' && in_array($a_component, $this->considered_objects, true)) {
            $manager = new ilFavouritesManager();
            $user_id = (int) $a_parameter['usr_id'];
            if (!ilObjUser::_exists($user_id)) {
                return;
            }
            $course_obj_id = (int) $a_parameter['obj_id'];
            $course_ref_id = (array) ilObject2::_getAllReferences($course_obj_id);
            foreach ($course_ref_id as $ref_id) {
                $manager->add($user_id, (int) $ref_id);
            }
        }
    }
}
