<?php

namespace CoreBundle\Security\Authorization\Voter;

use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use OneLogin\Saml2\Auth;

class BloqueVoter implements VoterInterface
{
    const VIEW = 'view';

    private $samlAuth;

    public function __construct(Auth $samlAuth)
    {
        $this->samlAuth = $samlAuth;
    }

    public function supportsAttribute($attribute)
    {
        return $attribute === self::VIEW;
    }

    public function supportsClass($class)
    {
        $interface = 'CoreBundle\Bloque\Tipo\BloqueInterface';

        return is_subclass_of($class, $interface);
    }

    public function vote(TokenInterface $token, $bloque, array $attributes)
    {
        if (!is_object($bloque) || !$this->supportsClass(get_class($bloque))) {
            return VoterInterface::ACCESS_ABSTAIN;
        }

        $user = $token->getUser();

        if ($bloque->isVisibleForUser($user, $this->samlAuth->getAttributes())) {
            return VoterInterface::ACCESS_GRANTED;
        }

        return VoterInterface::ACCESS_DENIED;
    }
}
