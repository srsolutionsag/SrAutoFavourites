<?php /*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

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
    public const EVENT_ADD_PARTICIPANT = 'addParticipant';
    public const EVENT_DELETE_PARTICIPANT = 'deleteParticipant';
    public const EVENT_ASSIGN_USER = 'assignUser';
    public const EVENT_DEASSIGN_USER = 'deassignUser';
    public const COMPONENT_SERVICES_ACCESS_CONTROL = 'Services/AccessControl';
    public const COMPONENT_MODULES_COURSE = 'Modules/Course';

    protected array  $considered_objects = [];

    protected ilFavouritesManager $manager;



    public function __construct(
        \ilDBInterface $db,
        \ilComponentRepositoryWrite $component_repository,
        string $id
    ) {
        parent::__construct($db, $component_repository, $id);
        if ($this->isActive()) {
            $this->considered_objects = $this->getConfig(ilSrAutoFavouritesConfigRecord::CNF_OBJECT_TYPES)
                                             ->getValue() ?? [];
            $this->manager = new ilFavouritesManager();
        }
    }


    public function getPluginName() : string
    {
        return self::PLUGIN_NAME;
    }


    public function handleEvent(
        string $a_component,
        string $a_event,
        array $a_parameter
    ): void {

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


    private function isInterestedInEvent(string $component, string $a_event, array $data) : bool
    {
        if (in_array(
            $a_event,
            [self::EVENT_ADD_PARTICIPANT, self::EVENT_DELETE_PARTICIPANT]
        )) {
            return true;
        }
        return $component === self::COMPONENT_SERVICES_ACCESS_CONTROL
            && in_array(
                $a_event,
                [self::EVENT_ASSIGN_USER, self::EVENT_DEASSIGN_USER]
            );
    }

}
