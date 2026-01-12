<?php

namespace App\Entity;

use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Patch;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use App\Repository\ProductRepository;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['product.read']],
    denormalizationContext: ['groups' => ['product.write']],
    paginationItemsPerPage: 5,
    operations: [
        new Get(
            security: "is_granted('ROLE_ADMIN') or object.getOwner() == user",
            securityMessage: 'You can only view your own products.'
        ),
        new GetCollection(
            security: "is_granted('ROLE_ADMIN')",
            securityMessage: 'Only admins can list all products.'
        ),
        new Post(
            security: "is_granted('ROLE_ADMIN')",
            securityMessage: 'Only admins can create products.'
        ),
        new Put(
            security: "is_granted('ROLE_ADMIN') or object.getOwner() == user",
            securityMessage: 'You can only update your own products.'
        ),
        new Patch(
            security: "is_granted('ROLE_ADMIN') or object.getOwner() == user",
            securityMessage: 'You can only update your own products.'
        ),
    ]
)]
#[ApiResource(
    uriTemplate: '/manufacturers/{id}/products',
    uriVariables: [
        'id' => new Link(
            fromClass: Manufacturer::class,
            fromProperty: 'products'
        )
    ],
    operations: [new GetCollection(), new Put()]
)]
#[ApiFilter(
    SearchFilter::class,
    properties: [
        'name' => 'partial',
        'description' => 'partial',
        'manufacturer.countryCode' => 'exact',
        'manufacturer.id' => 'exact'
    ]
)]
#[ApiFilter(
    OrderFilter::class,
    properties: [
        'issueDate' => [
            'default_direcion' => 'desc'
        ],
        'name' => [
            'default_direction' => 'asc'
        ]
    ]
)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank]
    #[Groups(['product.read', 'product.write'])]
    #[ORM\Column(length: 128)]
    private string $name = '';

    #[Assert\NotBlank]
    #[Groups(['product.read', 'product.write'])]
    #[ORM\Column(length: 255)]
    private string $description = '';

    #[Assert\NotNull]
    #[Groups(['product.read', 'product.write'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTime $issueDate = null;

    #[Groups(['product.read', 'product.write'])]
    #[ORM\ManyToOne(inversedBy: 'products')]
    private ?Manufacturer $manufacturer = null;

    #[Groups(['product.read', 'product.write'])]
    #[ORM\Column(length: 12, nullable: true)]
    private ?string $mpn = null;

    #[Groups(['product.read', 'product.write'])]
    #[ORM\ManyToOne(inversedBy: 'products')]
    private ?User $owner = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getIssueDate(): ?\DateTime
    {
        return $this->issueDate;
    }

    public function setIssueDate(?\DateTime $issueDate): static
    {
        $this->issueDate = $issueDate;

        return $this;
    }

    public function getManufacturer(): ?Manufacturer
    {
        return $this->manufacturer;
    }

    public function setManufacturer(?Manufacturer $manufacturer): static
    {
        $this->manufacturer = $manufacturer;

        return $this;
    }

    public function getMpn(): ?string
    {
        return $this->mpn;
    }

    public function setMpn(?string $mpn): static
    {
        $this->mpn = $mpn;

        return $this;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }
}
