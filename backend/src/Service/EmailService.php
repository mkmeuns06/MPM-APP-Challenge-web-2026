<?php

namespace App\Service;

use App\Entity\Order;
use App\Entity\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

/**
 * Service d'envoi d'emails
 * Gère l'envoi de tous les emails transactionnels
 */
class EmailService
{
    public function __construct(
        private MailerInterface $mailer,
        private string $fromEmail,
        private string $fromName
    ) {}

    /**
     * Envoyer un email de confirmation d'inscription
     *
     * @param User $user L'utilisateur
     * @return void
     */
    public function sendRegistrationConfirmation(User $user): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
            ->subject('Bienvenue sur MPM Grossiste')
            ->htmlTemplate('email/registration.html.twig')
            ->context([
                'user' => $user,
                'login_url' => 'https://mpm-grossiste.com/login'
            ]);

        $this->mailer->send($email);
    }

    /**
     * Envoyer un email de réinitialisation de mot de passe
     *
     * @param User $user L'utilisateur
     * @param string $resetToken Le token de réinitialisation
     * @return void
     */
    public function sendPasswordResetEmail(User $user, string $resetToken): void
    {
        $resetUrl = sprintf('https://mpm-grossiste.com/reset-password?token=%s', $resetToken);

        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
            ->subject('Réinitialisation de votre mot de passe')
            ->htmlTemplate('email/password_reset.html.twig')
            ->context([
                'user' => $user,
                'reset_url' => $resetUrl,
                'token_expiry_hours' => 24
            ]);

        $this->mailer->send($email);
    }

    /**
     * Envoyer un email de confirmation de commande
     *
     * @param Order $order La commande
     * @return void
     */
    public function sendOrderConfirmation(Order $order): void
    {
        $user = $order->getUtilisateur();
        $orderUrl = sprintf('https://mpm-grossiste.com/orders/%d', $order->getId());

        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
            ->subject(sprintf('Confirmation de commande #%s', $order->getNumeroCommande()))
            ->htmlTemplate('email/order_confirmation.html.twig')
            ->context([
                'order' => $order,
                'user' => $user,
                'order_url' => $orderUrl,
                'items' => $order->getArticles(),
                'billing_address' => $order->getAdresseFacturation(),
                'shipping_address' => $order->getAdresseLivraison()
            ]);

        $this->mailer->send($email);
    }

    /**
     * Envoyer un email de confirmation d'expédition
     *
     * @param Order $order La commande
     * @return void
     */
    public function sendShippingConfirmation(Order $order): void
    {
        $user = $order->getUtilisateur();
        $trackingUrl = $this->getTrackingUrl($order->getTransporteur(), $order->getNumeroSuivi());

        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
            ->subject(sprintf('Votre commande #%s a été expédiée', $order->getNumeroCommande()))
            ->htmlTemplate('email/order_shipped.html.twig')
            ->context([
                'order' => $order,
                'user' => $user,
                'carrier' => $order->getTransporteur(),
                'tracking_number' => $order->getNumeroSuivi(),
                'tracking_url' => $trackingUrl,
                'estimated_delivery' => $order->getDateLivraisonEstimee()
            ]);

        $this->mailer->send($email);
    }

    /**
     * Envoyer un email de confirmation de livraison
     *
     * @param Order $order La commande
     * @return void
     */
    public function sendDeliveryConfirmation(Order $order): void
    {
        $user = $order->getUtilisateur();
        $reviewUrl = sprintf('https://mpm-grossiste.com/orders/%d/review', $order->getId());

        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
            ->subject(sprintf('Votre commande #%s a été livrée', $order->getNumeroCommande()))
            ->htmlTemplate('email/order_delivered.html.twig')
            ->context([
                'order' => $order,
                'user' => $user,
                'review_url' => $reviewUrl,
                'delivery_date' => $order->getDateLivraison()
            ]);

        $this->mailer->send($email);
    }

    /**
     * Envoyer un email d'annulation de commande
     *
     * @param Order $order La commande
     * @param string|null $reason Raison de l'annulation
     * @return void
     */
    public function sendOrderCancellation(Order $order, ?string $reason = null): void
    {
        $user = $order->getUtilisateur();

        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
            ->subject(sprintf('Annulation de la commande #%s', $order->getNumeroCommande()))
            ->htmlTemplate('email/order_cancelled.html.twig')
            ->context([
                'order' => $order,
                'user' => $user,
                'reason' => $reason,
                'refund_info' => 'Le remboursement sera effectué sous 5 à 10 jours ouvrés.'
            ]);

        $this->mailer->send($email);
    }

    /**
     * Envoyer une alerte de stock faible (pour l'administrateur)
     *
     * @param array $lowStockProducts Produits avec stock faible
     * @param string $adminEmail Email de l'administrateur
     * @return void
     */
    public function sendLowStockAlert(array $lowStockProducts, string $adminEmail): void
    {
        if (empty($lowStockProducts)) {
            return;
        }

        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($adminEmail, 'Administrateur MPM'))
            ->subject(sprintf('Alerte stock: %d produits à réapprovisionner', count($lowStockProducts)))
            ->htmlTemplate('email/low_stock_alert.html.twig')
            ->context([
                'products' => $lowStockProducts,
                'threshold' => 10
            ]);

        $this->mailer->send($email);
    }

    /**
     * Envoyer un email de newsletter
     *
     * @param array $users Liste des utilisateurs
     * @param string $subject Sujet de la newsletter
     * @param array $content Contenu de la newsletter
     * @return void
     */
    public function sendNewsletter(array $users, string $subject, array $content): void
    {
        foreach ($users as $user) {
            $email = (new TemplatedEmail())
                ->from(new Address($this->fromEmail, $this->fromName))
                ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
                ->subject($subject)
                ->htmlTemplate('email/newsletter.html.twig')
                ->context([
                    'user' => $user,
                    'content' => $content,
                    'unsubscribe_url' => sprintf('https://mpm-grossiste.com/unsubscribe?email=%s', urlencode($user->getEmail()))
                ]);

            $this->mailer->send($email);
        }
    }

    /**
     * Envoyer un email de notification d'avis validé
     *
     * @param User $user L'utilisateur qui a laissé l'avis
     * @param string $productName Le nom du produit
     * @return void
     */
    public function sendReviewValidatedNotification(User $user, string $productName): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
            ->subject('Votre avis a été publié')
            ->htmlTemplate('email/review_validated.html.twig')
            ->context([
                'user' => $user,
                'product_name' => $productName
            ]);

        $this->mailer->send($email);
    }

    /**
     * Envoyer un email de demande d'avis après livraison
     *
     * @param Order $order La commande
     * @return void
     */
    public function sendReviewRequest(Order $order): void
    {
        $user = $order->getUtilisateur();
        $reviewUrl = sprintf('https://mpm-grossiste.com/orders/%d/review', $order->getId());

        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
            ->subject('Donnez votre avis sur vos achats')
            ->htmlTemplate('email/review_request.html.twig')
            ->context([
                'order' => $order,
                'user' => $user,
                'review_url' => $reviewUrl,
                'items' => $order->getArticles()
            ]);

        $this->mailer->send($email);
    }

    /**
     * Envoyer un email de notification de produit de nouveau en stock
     *
     * @param User $user L'utilisateur
     * @param string $productName Le nom du produit
     * @param string $productUrl L'URL du produit
     * @return void
     */
    public function sendBackInStockNotification(User $user, string $productName, string $productUrl): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getNom() . ' ' . $user->getPrenom()))
            ->subject(sprintf('%s est de nouveau disponible !', $productName))
            ->htmlTemplate('email/back_in_stock.html.twig')
            ->context([
                'user' => $user,
                'product_name' => $productName,
                'product_url' => $productUrl
            ]);

        $this->mailer->send($email);
    }

    /**
     * Générer l'URL de suivi selon le transporteur
     *
     * @param string|null $carrier Le transporteur
     * @param string|null $trackingNumber Le numéro de suivi
     * @return string|null L'URL de suivi ou null
     */
    private function getTrackingUrl(?string $carrier, ?string $trackingNumber): ?string
    {
        if (!$carrier || !$trackingNumber) {
            return null;
        }

        $trackingUrls = [
            'colissimo' => 'https://www.laposte.fr/outils/suivre-vos-envois?code=' . $trackingNumber,
            'chronopost' => 'https://www.chronopost.fr/tracking-no-cms/suivi-page?listeNumerosLT=' . $trackingNumber,
            'ups' => 'https://www.ups.com/track?loc=fr_FR&tracknum=' . $trackingNumber,
            'dhl' => 'https://www.dhl.com/fr-fr/home/tracking.html?tracking-id=' . $trackingNumber,
            'fedex' => 'https://www.fedex.com/fedextrack/?tracknumbers=' . $trackingNumber,
        ];

        $carrierLower = strtolower($carrier);
        return $trackingUrls[$carrierLower] ?? null;
    }

    /**
     * Envoyer un email personnalisé
     *
     * @param string $to Email du destinataire
     * @param string $toName Nom du destinataire
     * @param string $subject Sujet
     * @param string $template Template Twig
     * @param array $context Contexte pour le template
     * @return void
     */
    public function sendCustomEmail(
        string $to,
        string $toName,
        string $subject,
        string $template,
        array $context = []
    ): void {
        $email = (new TemplatedEmail())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($to, $toName))
            ->subject($subject)
            ->htmlTemplate($template)
            ->context($context);

        $this->mailer->send($email);
    }
}
