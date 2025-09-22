<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`Commmandes`')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $order_date = null;

    #[ORM\Column]
    private ?float $total_amount = null;

    /**
     * @var Collection<int, OrderItem>
     */
    #[ORM\OneToMany(targetEntity: OrderItem::class, mappedBy: 'theOrder')]
    private Collection $theOrder;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    public function __construct()
    {
        $this->theOrder = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrderDate(): ?\DateTime
    {
        return $this->order_date;
    }

    public function setOrderDate(\DateTime $order_date): static
    {
        $this->order_date = $order_date;

        return $this;
    }

    public function getTotalAmount(): ?float
    {
        return $this->total_amount;
    }

    public function setTotalAmount(float $total_amount): static
    {
        $this->total_amount = $total_amount;

        return $this;
    }

    /**
     * @return Collection<int, OrderItem>
     */
    public function getTheOrder(): Collection
    {
        return $this->theOrder;
    }

    public function addTheOrder(OrderItem $theOrder): static
    {
        if (!$this->theOrder->contains($theOrder)) {
            $this->theOrder->add($theOrder);
            $theOrder->setTheOrder($this);
        }

        return $this;
    }

    public function removeTheOrder(OrderItem $theOrder): static
    {
        if ($this->theOrder->removeElement($theOrder)) {
            // set the owning side to null (unless already changed)
            if ($theOrder->getTheOrder() === $this) {
                $theOrder->setTheOrder(null);
            }
        }

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }
}
