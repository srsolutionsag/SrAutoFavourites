<?php declare(strict_types=1);

require_once __DIR__ . "/../vendor/autoload.php";

/**
 * Class ilSrAutoFavouritesPlugin
 *
 * @author       Fabian Schmid <fs@studer-raimann.ch>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrAutoFavouritesPlugin extends ilEventHookPlugin
{
    use ilSrAutoFavouritesConfigHelper;
    
    public const PLUGIN_ID = "srautofav";
    public const PLUGIN_NAME = "SrAutoFavourites";
    public const PLUGIN_CLASS_NAME = self::class;
    const EVENT_ADD_PARTICIPANT = 'addParticipant';
    const EVENT_DELETE_PARTICIPANT = 'deleteParticipant';
    const EVENT_ASSIGN_USER = 'assignUser';
    const EVENT_DEASSIGN_USER = 'deassignUser';
    const COMPONENT_SERVICES_ACCESS_CONTROL = 'Services/AccessControl';
    const COMPONENT_MODULES_COURSE = 'Modules/Course';
    
    /**
     * @var self|null
     */
    protected static $instance = null;
    /**
     * @var array
     */
    protected $considered_objects = [];
    /**
     * @var ilFavouritesManager
     */
    protected $manager;
    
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
        if ($this->isActive()) {
            $this->considered_objects = $this->getConfig(ilSrAutoFavouritesConfigRecord::CNF_OBJECT_TYPES)
                                             ->getValue() ?? [];
            $this->manager = new ilFavouritesManager();
        }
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
        
        // whenever a participant is added or removed to one of the configured object-types,
        // the object will automatically be added/removed to their favourites.
        if ($this->isInterestedInEvent($a_component, $a_event, $a_parameter)) {
            switch ($a_event) {
                case self::EVENT_ADD_PARTICIPANT:
                case self::EVENT_DELETE_PARTICIPANT:
                    if (in_array($a_component, $this->considered_objects, true)) {
                        $this->handleObjectEvent($a_event, $a_parameter);
                    }
                    break;
                case self::EVENT_ASSIGN_USER:
                case self::EVENT_DEASSIGN_USER:
                    $this->handleRoleEvents($a_event, $a_parameter);
                    break;
            }
        }
    }
    
    private function add(int $user_id, int $course_obj_id) : void
    {
        if (!ilObjUser::_exists($user_id)) {
            return;
        }
        $course_ref_id = (array) ilObject2::_getAllReferences($course_obj_id);
        foreach ($course_ref_id as $ref_id) {
            $this->manager->add($user_id, (int) $ref_id);
        }
    }
    
    private function remove(int $user_id, int $course_obj_id) : void
    {
        if (!ilObjUser::_exists($user_id)) {
            return;
        }
        $course_ref_id = (array) ilObject2::_getAllReferences($course_obj_id);
        foreach ($course_ref_id as $ref_id) {
            $this->manager->remove($user_id, (int) $ref_id);
        }
    }
    
    private function handleRoleEvents(string $a_event, array $a_parameter) : void
    {
        if ($a_parameter['type'] !== 'crs' && $a_parameter['type'] !== 'grp') {
            return;
        }
        $user_id = (int) $a_parameter['usr_id'];
        $course_obj_id = (int) $a_parameter['obj_id'];
        switch ($a_event) {
            case self::EVENT_ASSIGN_USER:
                $this->add($user_id, $course_obj_id);
                break;
            case self::EVENT_DEASSIGN_USER:
                $this->remove($user_id, $course_obj_id);
                break;
            default:
                // nothing to do here
                break;
        }
    }
    
    private function handleObjectEvent(string $a_event, array $a_parameter) : void
    {
        $user_id = (int) $a_parameter['usr_id'];
        $object_id = (int) $a_parameter['obj_id'];
        switch ($a_event) {
            case self::EVENT_ADD_PARTICIPANT:
                $this->add($user_id, $object_id);
                break;
            case self::EVENT_DELETE_PARTICIPANT:
                $this->remove($user_id, $object_id);
                break;
            default:
                // nothing to do here
                break;
        }
    }
    
    /**
     * @param string $a_event
     * @return bool
     */
    private function isInterestedInEvent(string $component, string $a_event, array $data) : bool
    {
        if (in_array(
            $a_event,
            [self::EVENT_ADD_PARTICIPANT, self::EVENT_DELETE_PARTICIPANT]
        )) {
            return true;
        }
        if ($component === self::COMPONENT_SERVICES_ACCESS_CONTROL
            && in_array(
                $a_event,
                [self::EVENT_ASSIGN_USER, self::EVENT_DEASSIGN_USER]
            )) {
            return true;
        }
        
        return false;
    }
    
}
