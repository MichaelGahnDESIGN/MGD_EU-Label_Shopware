<?php declare(strict_types=1);

namespace Mgd\EuLabel\Mail;

use Shopware\Core\Content\Flow\Events\FlowSendMailActionEvent;
use Shopware\Core\Content\MailTemplate\Aggregate\MailTemplateType\MailTemplateTypeEntity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Mime\Part\DataPart;

final class OrderConfirmationNotice implements EventSubscriberInterface
{
    private const CONFIG = 'MgdEuLabel.config.';

    public function __construct(
        private readonly SystemConfigService $config,
        private readonly EntityRepository $templateTypes,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [FlowSendMailActionEvent::class => 'addNotice'];
    }

    public function addNotice(FlowSendMailActionEvent $event): void
    {
        if ($event->getStorableFlow()->getName() !== 'checkout.order.placed') {
            return;
        }

        $mail = $event->getDataBag();
        $channel = $mail->get('salesChannelId');
        if (!is_string($channel) || !Uuid::isValid($channel)
            || !$this->config->getBool(self::CONFIG . 'orderConfirmationAttachment', $channel)
        ) {
            return;
        }

        // Der Bestell-Flow kann auch andere Vorlagen versenden, etwa interne Benachrichtigungen.
        $template = $event->getMailTemplate();
        $type = $template->getMailTemplateType();
        $typeId = $template->getMailTemplateTypeId();
        if ($type === null && $typeId !== null && Uuid::isValid($typeId)) {
            $type = $this->templateTypes->search(new Criteria([$typeId]), $event->getContext())->first();
        }
        if (!$type instanceof MailTemplateTypeEntity || $type->getTechnicalName() !== 'order_confirmation_mail') {
            return;
        }

        $english = $this->config->get(self::CONFIG . 'language', $channel) === 'en';
        $language = $english ? 'en' : 'de';
        $name = $english ? 'EU-Legal-Guarantee.pdf' : 'EU-Gewaehrleistung.pdf';
        // Shopware kapselt gesetzte Listen als DataBag. all() liefert die Anhänge für den Maildienst als Array.
        $attachments = $mail->all()['attachments'] ?? [];
        if (!is_array($attachments)) {
            return;
        }
        foreach ($attachments as $attachment) {
            if ($attachment instanceof DataPart && $attachment->getFilename() === $name) {
                return;
            }
        }

        // Das PDF kommt unverändert aus dem Plugin-Paket. Fehlt es, bleibt die Bestellmail versandfähig.
        $pdf = @file_get_contents(__DIR__ . '/../Resources/mail/legal-guarantee-' . $language . '.pdf');
        if ($pdf === false || !str_starts_with($pdf, '%PDF-')) {
            return;
        }

        $message = $english
            ? 'The official EU notice on the legal guarantee is attached as a PDF.'
            : 'Die offizielle EU-Information zur gesetzlichen Gewährleistung finden Sie als PDF im Anhang.';

        $html = $mail->get('contentHtml');
        if (is_string($html) && $html !== '') {
            $paragraph = '<p>' . htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
            $position = strripos($html, '</body>');
            $mail->set('contentHtml', $position === false ? $html . $paragraph : substr_replace($html, $paragraph, $position, 0));
        }

        $plain = $mail->get('contentPlain');
        if (is_string($plain) && $plain !== '') {
            $mail->set('contentPlain', $plain . "\n\n" . $message);
        }

        $attachments[] = new DataPart($pdf, $name, 'application/pdf');
        $mail->set('attachments', $attachments);
    }
}
