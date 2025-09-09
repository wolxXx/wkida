<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\OrderRepository")]
#[ORM\Table(name: "orders")]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255, name: "customer_name")]
    private string $customerName;

    #[ORM\Column(type: "string", length: 255, name: "customer_email")]
    private string $customerEmail;

    #[ORM\Column(type: "string", length: 255, name: "customer_address")]
    private string $customerAddress;

    #[ORM\Column(type: "string", length: 255, name: "customer_city")]
    private string $customerCity;

    #[ORM\Column(type: "string", length: 20, name: "customer_postal_code")]
    private string $customerPostalCode;

    #[ORM\Column(type: "string", length: 255, name: "customer_country")]
    private string $customerCountry;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, name: "total_amount")]
    private float $totalAmount = 0.0;

    #[ORM\Column(type: "string", length: 50, name: "status")]
    private string $status;

    #[ORM\OneToMany(mappedBy: "order", targetEntity: "OrderItem", cascade: ["persist", "remove"])]
    private Collection $orderItems;

    #[ORM\Column(type: "datetime", name: "created_at")]
    private \DateTime $createdAt;

    #[ORM\Column(type: "datetime", nullable: true, name: "updated_at")]
    private ?\DateTime $updatedAt = null;

    #[ORM\Column(type: "string", length: 50, name: "payment_method", nullable: true)]
    private ?string $paymentMethod = null;

    public function __construct()
    {
        $this->orderItems = new ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCustomerName(): string
    {
        return $this->customerName;
    }

    public function setCustomerName(string $customerName): self
    {
        $this->customerName = $customerName;
        return $this;
    }

    public function getCustomerEmail(): string
    {
        return $this->customerEmail;
    }

    public function setCustomerEmail(string $customerEmail): self
    {
        $this->customerEmail = $customerEmail;
        return $this;
    }

    public function getCustomerAddress(): string
    {
        return $this->customerAddress;
    }

    public function setCustomerAddress(string $customerAddress): self
    {
        $this->customerAddress = $customerAddress;
        return $this;
    }

    public function getCustomerCity(): string
    {
        return $this->customerCity;
    }

    public function setCustomerCity(string $customerCity): self
    {
        $this->customerCity = $customerCity;
        return $this;
    }

    public function getCustomerPostalCode(): string
    {
        return $this->customerPostalCode;
    }

    public function setCustomerPostalCode(string $customerPostalCode): self
    {
        $this->customerPostalCode = $customerPostalCode;
        return $this;
    }

    public function getCustomerCountry(): string
    {
        return $this->customerCountry;
    }

    public function setCustomerCountry(string $customerCountry): self
    {
        $this->customerCountry = $customerCountry;
        return $this;
    }

    public function getTotalAmount(): float
    {
        return $this->totalAmount;
    }

    public function setTotalAmount(float $totalAmount): self
    {
        $this->totalAmount = $totalAmount;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getOrderItems(): Collection
    {
        return $this->orderItems;
    }

    public function addOrderItem(OrderItem $orderItem): self
    {
        if (!$this->orderItems->contains($orderItem)) {
            $this->orderItems[] = $orderItem;
            $orderItem->setOrder($this);
        }

        return $this;
    }

    public function removeOrderItem(OrderItem $orderItem): self
    {
        if ($this->orderItems->removeElement($orderItem)) {
            // set the owning side to null (unless already changed)
            if ($orderItem->getOrder() === $this) {
                $orderItem->setOrder(null);
            }
        }

        return $this;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getPaymentMethod(): ?string
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(?string $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;
        return $this;
    }
}
