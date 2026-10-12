<?php

require_once(__DIR__ . "/userGatewayInterface.php");

class ModelUser
{
    private UserGatewayInterface $gateway;

    public function __construct(UserGatewayInterface $gateway)
    {
        $this->gateway = $gateway;
    }

    public function getAll(): array
    {
        return $this->gateway->findAll();
    }

    /**
     * Adhérents en attente de validation
     */
    public function getPending(): array
    {
        return array_values(array_filter(
            $this->getAll(),
            fn(User $u) => $u->getStatus() === 'pending'
        ));
    }

    /**
     * Adhérents validés, dans l'ordre donné par la gateway (derniers validés en bas)
     */
    public function getValidated(): array
    {
        return array_values(array_filter(
            $this->getAll(),
            fn(User $u) => $u->getStatus() === 'valid'
        ));
    }

    /**
     * Valide une adhésion en attente. Retourne false si l'adhérent n'existe pas ou n'est plus en attente.
     */
    public function validate(int $id): bool
    {
        $user = $this->gateway->findById($id);
        if ($user === null || !$user->isPending()) {
            return false;
        }
        return $this->gateway->validate($id);
    }

    /**
     * Refuse (supprime) une adhésion en attente. On ne supprime jamais un adhérent déjà validé.
     */
    public function refuse(int $id): bool
    {
        $user = $this->gateway->findById($id);
        if ($user === null || !$user->isPending()) {
            return false;
        }
        return $this->gateway->delete($id);
    }
}

?>
