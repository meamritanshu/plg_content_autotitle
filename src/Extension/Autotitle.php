<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  Content.autotitle
 *
 * @copyright   Copyright (C) 2026 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Joomla\Plugin\Content\Autotitle\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Event\Content\ContentPrepareFormEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Router\Route;
use Joomla\Event\SubscriberInterface;

final class Autotitle extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    /**
     * Returns the events this subscriber listens to.
     *
     * @return  array<string, string>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onContentPrepareForm' => 'onContentPrepareForm',
        ];
    }

    /**
     * Inject the prefill script only on the administrator article form.
     */
    public function onContentPrepareForm(ContentPrepareFormEvent $event): void
    {
        $form = $event->getForm();
        $app  = $this->getApplication();

        if (!$app->isClient('administrator')) {
            return;
        }

        if ($form->getName() !== 'com_content.article') {
            return;
        }

        $input          = $app->getInput();
        $isArticleEditView = $input->getCmd('option') === 'com_content'
            && $input->getCmd('view') === 'article';
        $isNewArticle   = $isArticleEditView && $input->getInt('id', 0) === 0;

        // Only load the script for new articles — no reason to fetch on existing ones.
        if (!$isNewArticle) {
            return;
        }

        $document = $app->getDocument();

        $document->getWebAssetManager()->registerAndUseScript(
            'plg_content_autotitle.articleprefill',
            'plg_content_autotitle/admin-article-prefill.js',
            [],
            ['defer' => true],
            ['core']
        );

        $document->addScriptOptions(
            'plg_content_autotitle',
            [
                'ajaxUrl' => Route::_('index.php?option=com_ajax&plugin=autotitle&group=content&format=json', false),
            ]
        );
    }

    /**
     * Ajax endpoint used by com_ajax via: plugin=autotitle&group=content
     *
     * @return  string[]
     */
    public function onAjaxAutotitle(): array
    {
        return [
            'title' => (string) $this->params->get('prefill_text', ''),
        ];
    }
}
