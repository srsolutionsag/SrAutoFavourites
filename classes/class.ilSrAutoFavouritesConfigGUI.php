<?php declare(strict_types=1);

require_once __DIR__ . "/../vendor/autoload.php";

use ILIAS\UI\Component\Input\Container\Form\Form;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 *
 * @ilCtrl_IsCalledBy ilSrAutoFavouritesConfigGUI: ilObjComponentSettingsGUI
 */
class ilSrAutoFavouritesConfigGUI extends ilPluginConfigGUI
{
    use ilSrAutoFavouritesConfigHelper;

    public const CMD_INDEX = 'configure';
    public const CMD_SAVE = 'save';

    /**
     * @var ilObjUser
     */
    protected $user;
    /**
     * @var \ILIAS\DI\RBACServices
     */
    protected $rbac;
    /**
     * @var \ILIAS\DI\HTTPServices
     */
    protected $http;
    /**
     * @var ilCtrl
     */
    protected $ctrl;
    /**
     * @var \ILIAS\DI\UIServices
     */
    protected $ui;

    /**
     * Initialize dependencies.
     */
    public function __construct()
    {
        global $DIC;

        $this->user = $DIC->user();
        $this->rbac = $DIC->rbac();
        $this->http = $DIC->http();
        $this->ctrl = $DIC->ctrl();
        $this->ui   = $DIC->ui();
    }

    /**
     * @param string $cmd
     * @return void
     */
    public function performCommand($cmd) : void
    {
        if (!$this->rbac->review()->isAssigned($this->user->getId(), SYSTEM_ROLE_ID)) {
            $this->displayErrorMessage($this->plugin_object->txt('permission_denied'));
            return;
        }

        switch ($cmd) {
            case self::CMD_INDEX:
            case self::CMD_SAVE:
                $this->{$cmd}();
                break;

            default:
                $this->displayErrorMessage($this->plugin_object->txt('command_not_found'));
                break;
        }
    }

    protected function configure() : void
    {
        $this->showConfigForm();
    }

    protected function save() : void
    {
        $form = $this->getConfigForm()->withRequest($this->http->request());
        $data = $form->getData();

        if (null !== $data) {
            foreach ($data as $identifier => $value) {
                $this->getConfig($identifier)->setValue($value)->store();
            }

            $this->ui->mainTemplate()->setOnScreenMessage('success', $this->plugin_object->txt('msg_config_success'), true);
            $this->ctrl->redirectByClass(self::class, self::CMD_INDEX);
        }

        $this->showConfigForm($form);
    }

    protected function showConfigForm(Form $form = null) : void
    {
        $this->ui->mainTemplate()->setContent(
            $this->ui->renderer()->render(
                $form ?? $this->getConfigForm()
            )
        );
    }

    protected function getConfigForm() : Form
    {
        return $this->ui->factory()->input()->container()->form()->standard(
            $this->ctrl->getFormActionByClass(self::class, self::CMD_SAVE),
            [
                ilSrAutoFavouritesConfigRecord::CNF_OBJECT_TYPES => $this->ui->factory()
                    ->input()->field()->multiSelect(
                        $this->plugin_object->txt(ilSrAutoFavouritesConfigRecord::CNF_OBJECT_TYPES),
                        [
                            'Modules/Course' => $this->plugin_object->txt('crs'),
                            'Modules/Group' => $this->plugin_object->txt('grp'),
                            'Modules/LearningSequence' => $this->plugin_object->txt('lso'),
                            'Modules/Session' => $this->plugin_object->txt('sess'),
                        ]
                    )->withValue(
                        (null !== ($config = ilSrAutoFavouritesConfigRecord::find(ilSrAutoFavouritesConfigRecord::CNF_OBJECT_TYPES))) ? $config->getValue() : null
                    )
                ,
            ]
        );
    }

    protected function displayErrorMessage(string $message) : void
    {
        $this->ui->mainTemplate()->setContent(
            $this->ui->renderer()->render(
                $this->ui->factory()->messageBox()->failure(
                    $message
                )
            )
        );
    }
}
