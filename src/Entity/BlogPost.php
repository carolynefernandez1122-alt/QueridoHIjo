<?php

namespace App\Entity;

use App\Repository\BlogPostRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BlogPostRepository::class)]
#[ORM\Table(name: 'blog_post')]
#[ORM\HasLifecycleCallbacks]
class BlogPost
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $content = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $excerpt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imagePath = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageAlt = null;

    #[ORM\Column(length: 100)]
    private ?string $category = null;

    #[ORM\Column(length: 20)]
    private string $status = 'draft'; // draft, published, rejected

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $metaDescription = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $metaKeywords = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $author = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $publishedAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    // Facebook post content généré par l'IA
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $facebookPostContent = null;

    // Token de validation pour preview Telegram
    #[ORM\Column(length: 64, nullable: true, unique: true)]
    private ?string $validationToken = null;

    // ID du post Facebook une fois publié
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $facebookPostId = null;

    // Statut de publication Facebook
    #[ORM\Column]
    private bool $publishedOnFacebook = false;

    // Nombre de vues (optionnel pour stats)
    #[ORM\Column]
    private int $views = 0;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
    }

    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;
        return $this;
    }

    public function getExcerpt(): ?string
    {
        return $this->excerpt;
    }

    public function setExcerpt(?string $excerpt): static
    {
        $this->excerpt = $excerpt;
        return $this;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function setImagePath(?string $imagePath): static
    {
        $this->imagePath = $imagePath;
        return $this;
    }

    public function getImageAlt(): ?string
    {
        return $this->imageAlt;
    }

    public function setImageAlt(?string $imageAlt): static
    {
        $this->imageAlt = $imageAlt;
        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getMetaDescription(): ?string
    {
        return $this->metaDescription;
    }

    public function setMetaDescription(?string $metaDescription): static
    {
        $this->metaDescription = $metaDescription;
        return $this;
    }

    public function getMetaKeywords(): ?array
    {
        return $this->metaKeywords;
    }

    public function setMetaKeywords(?array $metaKeywords): static
    {
        $this->metaKeywords = $metaKeywords;
        return $this;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(?string $author): static
    {
        $this->author = $author;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getPublishedAt(): ?\DateTimeInterface
    {
        return $this->publishedAt;
    }

    public function setPublishedAt(?\DateTimeInterface $publishedAt): static
    {
        $this->publishedAt = $publishedAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function getFacebookPostContent(): ?string
    {
        return $this->facebookPostContent;
    }

    public function setFacebookPostContent(?string $facebookPostContent): static
    {
        $this->facebookPostContent = $facebookPostContent;
        return $this;
    }

    public function getValidationToken(): ?string
    {
        return $this->validationToken;
    }

    public function setValidationToken(?string $validationToken): static
    {
        $this->validationToken = $validationToken;
        return $this;
    }

    public function generateValidationToken(): static
    {
        $this->validationToken = bin2hex(random_bytes(32));
        return $this;
    }

    public function getFacebookPostId(): ?string
    {
        return $this->facebookPostId;
    }

    public function setFacebookPostId(?string $facebookPostId): static
    {
        $this->facebookPostId = $facebookPostId;
        return $this;
    }

    public function isPublishedOnFacebook(): bool
    {
        return $this->publishedOnFacebook;
    }

    public function setPublishedOnFacebook(bool $publishedOnFacebook): static
    {
        $this->publishedOnFacebook = $publishedOnFacebook;
        return $this;
    }

    public function getViews(): int
    {
        return $this->views;
    }

    public function incrementViews(): static
    {
        $this->views++;
        return $this;
    }

    /**
     * Retourne l'URL complète de l'article
     */
    public function getUrl(): string
    {
        return '/blog/' . $this->getCategorySlug() . '/' . $this->slug;
    }

    /**
     * Retourne le slug de la catégorie (pour URL)
     */
    public function getCategorySlug(): string
    {
        return match($this->category) {
            'Consejos para Familias' => 'consejos-familias',
            'Consejos para Cuidadores' => 'consejos-cuidadores',
            'Salud y Bienestar Senior' => 'salud-bienestar',
            'Testimonios' => 'testimonios',
            'Legislación y Ayudas' => 'legislacion-ayudas',
            'Actividades y Estimulación' => 'actividades-estimulacion',
            'Nutrición y Alimentación' => 'nutricion-alimentacion',
            'Noticias QueridoHijo' => 'noticias',
            default => 'general'
        };
    }

    /**
     * Retourne toutes les catégories disponibles
     */
    public static function getCategories(): array
    {
        return [
            'Consejos para Familias',
            'Consejos para Cuidadores',
            'Salud y Bienestar Senior',
            'Testimonios',
            'Legislación y Ayudas',
            'Actividades y Estimulación',
            'Nutrición y Alimentación',
            'Noticias QueridoHijo',
        ];
    }

    /**
     * Retourne les catégories actives pour l'IA (sans Testimonios)
     */
    public static function getAICategories(): array
    {
        return [
            'Consejos para Familias',
            'Consejos para Cuidadores',
            'Salud y Bienestar Senior',
            'Legislación y Ayudas',
            'Actividades y Estimulación',
            'Nutrición y Alimentación',
            'Noticias QueridoHijo',
        ];
    }
}
