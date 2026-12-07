<?php
namespace App\EventListener;

use App\Entity\Historique;
use App\Entity\Marque;
use App\Entity\Voiture;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Doctrine\ORM\Events;
use Symfony\Bundle\SecurityBundle\Security;

#[AsDoctrineListener(event: Events::onFlush)]
final class OldCarsAuditListener
{
    public function __construct(private Security $security) {}

    public function onFlush(OnFlushEventArgs $args): void
    {
        $actor = $this->security->getUser();
        if (!$actor || !$this->security->isGranted('ROLE_ADMIN')) { return; }
        $em = $args->getObjectManager();
        $uow = $em->getUnitOfWork();
        $groups = ['AJOUT' => $uow->getScheduledEntityInsertions(), 'MODIFICATION' => $uow->getScheduledEntityUpdates(), 'SUPPRESSION' => $uow->getScheduledEntityDeletions()];
        foreach ($groups as $action => $entities) {
            foreach ($entities as $entity) {
                if ($entity instanceof Voiture) { $name = 'Voiture : '.$entity->getNomVoiture(); }
                elseif ($entity instanceof Marque) { $name = 'Marque : '.$entity->getNomMarque(); }
                else { continue; }
                if ($entity->getId() !== null) { $name .= ' (#'.$entity->getId().')'; }
                $log = new Historique($actor->getUserIdentifier(), $action, $name);
                $em->persist($log);
                $uow->computeChangeSet($em->getClassMetadata(Historique::class), $log);
            }
        }
    }
}
