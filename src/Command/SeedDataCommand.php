<?php

namespace App\Command;

use App\Entity\User;
use App\Entity\Category;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:seed-data',
    description: 'Seed database with test data',
)]
class SeedDataCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('Creating admin user...');

        // Check if admin exists
        $existingAdmin = $this->em->getRepository(User::class)->findOneBy(['email' => 'admin@sportshop.com']);
        if (!$existingAdmin) {
            $admin = new User();
            $admin->setEmail('admin@sportshop.com');
            $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
            $admin->setFirstname('Admin');
            $admin->setLastname('User');
            $admin->setRoles(['ROLE_ADMIN']);
            $this->em->persist($admin);
        } else {
            $output->writeln('Admin user already exists, skipping...');
        }

        // Create regular users
        $users = [
            ['email' => 'user@sportshop.com', 'password' => 'user123', 'firstname' => 'John', 'lastname' => 'Doe'],
            ['email' => 'ahmed@gmail.com', 'password' => 'ahmed123', 'firstname' => 'Ahmed', 'lastname' => 'Ben Ali'],
            ['email' => 'sarah@gmail.com', 'password' => 'sarah123', 'firstname' => 'Sarah', 'lastname' => 'Trabelsi'],
            ['email' => 'mohamed@gmail.com', 'password' => 'mohamed123', 'firstname' => 'Mohamed', 'lastname' => 'Khelifi'],
        ];

        foreach ($users as $userData) {
            $existingUser = $this->em->getRepository(User::class)->findOneBy(['email' => $userData['email']]);
            if (!$existingUser) {
                $user = new User();
                $user->setEmail($userData['email']);
                $user->setPassword($this->passwordHasher->hashPassword($user, $userData['password']));
                $user->setFirstname($userData['firstname']);
                $user->setLastname($userData['lastname']);
                $this->em->persist($user);
            }
        }

        // Create seller users (not approved yet)
        $existingSeller1 = $this->em->getRepository(User::class)->findOneBy(['email' => 'seller1@sportshop.com']);
        if (!$existingSeller1) {
            $seller1 = new User();
            $seller1->setEmail('seller1@sportshop.com');
            $seller1->setPassword($this->passwordHasher->hashPassword($seller1, 'seller123'));
            $seller1->setFirstname('Karim');
            $seller1->setLastname('Jebali');
            $seller1->setRoles(['ROLE_SELLER']);
            $seller1->setIsSellerApproved(false);
            $this->em->persist($seller1);
        }

        $existingSeller2 = $this->em->getRepository(User::class)->findOneBy(['email' => 'seller2@sportshop.com']);
        if (!$existingSeller2) {
            $seller2 = new User();
            $seller2->setEmail('seller2@sportshop.com');
            $seller2->setPassword($this->passwordHasher->hashPassword($seller2, 'seller123'));
            $seller2->setFirstname('Leila');
            $seller2->setLastname('Mansouri');
            $seller2->setRoles(['ROLE_SELLER']);
            $seller2->setIsSellerApproved(true);
            $this->em->persist($seller2);
        }

        $output->writeln('Creating categories...');

        // Create categories
        $categories = [
            ['name' => 'Football', 'slug' => 'football'],
            ['name' => 'Basketball', 'slug' => 'basketball'],
            ['name' => 'Running', 'slug' => 'running'],
            ['name' => 'Tennis', 'slug' => 'tennis'],
        ];

        $categoryEntities = [];
        foreach ($categories as $catData) {
            $existingCategory = $this->em->getRepository(Category::class)->findOneBy(['slug' => $catData['slug']]);
            if (!$existingCategory) {
                $category = new Category();
                $category->setName($catData['name']);
                $category->setSlug($catData['slug']);
                $this->em->persist($category);
                $categoryEntities[$catData['slug']] = $category;
            } else {
                $categoryEntities[$catData['slug']] = $existingCategory;
            }
        }

        $output->writeln('Creating products...');

        // Create products (prices in TND)
        $products = [
            // Football products
            [
                'name' => 'Maillot de Football Adidas',
                'slug' => 'maillot-football-adidas',
                'description' => 'Maillot de football professionnel Adidas, respirant et confortable pour les matchs. Matériau de haute qualité.',
                'price' => '165.00',
                'stock' => 50,
                'category' => 'football',
                'approved' => true,
            ],
            [
                'name' => 'Ballon de Football Nike',
                'slug' => 'ballon-football-nike',
                'description' => 'Ballon de football officiel Nike, qualité professionnelle. Parfait pour les entraînements et matchs.',
                'price' => '99.00',
                'stock' => 30,
                'category' => 'football',
                'approved' => true,
            ],
            [
                'name' => 'Short de Football Puma',
                'slug' => 'short-football-puma',
                'description' => 'Short de football Puma, léger et résistant. Confort optimal pour les performances.',
                'price' => '82.50',
                'stock' => 60,
                'category' => 'football',
                'approved' => true,
            ],
            [
                'name' => 'Chaussettes de Football Nike',
                'slug' => 'chaussettes-football-nike',
                'description' => 'Chaussettes de football Nike, hautes et confortables. Protection et support optimal.',
                'price' => '25.00',
                'stock' => 100,
                'category' => 'football',
                'approved' => true,
            ],
            [
                'name' => 'Protège-tibias Adidas',
                'slug' => 'protege-tibias-adidas',
                'description' => 'Protège-tibias Adidas professionnels, légers et résistants. Protection maximale.',
                'price' => '45.00',
                'stock' => 75,
                'category' => 'football',
                'approved' => true,
            ],
            // Running products
            [
                'name' => 'Chaussures de Running Nike Air',
                'slug' => 'chaussures-running-nike-air',
                'description' => 'Chaussures de running haut de gamme avec technologie Air pour un confort optimal. Idéales pour la course longue distance.',
                'price' => '429.00',
                'stock' => 25,
                'category' => 'running',
                'approved' => true,
            ],
            [
                'name' => 'T-shirt Running Adidas',
                'slug' => 'tshirt-running-adidas',
                'description' => 'T-shirt de running Adidas, respirant et léger. Technologie ClimaLite pour évacuer la transpiration.',
                'price' => '75.00',
                'stock' => 80,
                'category' => 'running',
                'approved' => true,
            ],
            [
                'name' => 'Short Running Nike Dri-FIT',
                'slug' => 'short-running-nike-dri-fit',
                'description' => 'Short de running Nike avec technologie Dri-FIT. Confort et liberté de mouvement.',
                'price' => '65.00',
                'stock' => 70,
                'category' => 'running',
                'approved' => true,
            ],
            [
                'name' => 'Montre Running Garmin',
                'slug' => 'montre-running-garmin',
                'description' => 'Montre GPS Garmin pour running avec suivi de fréquence cardiaque. Parfaite pour suivre vos performances.',
                'price' => '550.00',
                'stock' => 15,
                'category' => 'running',
                'approved' => true,
            ],
            // Tennis products
            [
                'name' => 'Raquette de Tennis Wilson',
                'slug' => 'raquette-tennis-wilson',
                'description' => 'Raquette de tennis professionnelle Wilson, légère et performante. Équilibre parfait pour tous les niveaux.',
                'price' => '297.00',
                'stock' => 15,
                'category' => 'tennis',
                'approved' => true,
            ],
            [
                'name' => 'Balles de Tennis Wilson',
                'slug' => 'balles-tennis-wilson',
                'description' => 'Balles de tennis Wilson professionnelles. Pack de 4 balles de qualité compétition.',
                'price' => '35.00',
                'stock' => 120,
                'category' => 'tennis',
                'approved' => true,
            ],
            [
                'name' => 'Chaussures Tennis Adidas',
                'slug' => 'chaussures-tennis-adidas',
                'description' => 'Chaussures de tennis Adidas avec support latéral. Stabilité et confort pour les courts.',
                'price' => '195.00',
                'stock' => 40,
                'category' => 'tennis',
                'approved' => true,
            ],
            // Basketball products
            [
                'name' => 'Ballon de Basketball Spalding',
                'slug' => 'ballon-basketball-spalding',
                'description' => 'Ballon de basketball officiel Spalding, taille 7. Qualité professionnelle pour matchs et entraînements.',
                'price' => '115.50',
                'stock' => 40,
                'category' => 'basketball',
                'approved' => true,
            ],
            [
                'name' => 'Maillot Basketball Nike',
                'slug' => 'maillot-basketball-nike',
                'description' => 'Maillot de basketball Nike, respirant et confortable. Design moderne et performant.',
                'price' => '85.00',
                'stock' => 55,
                'category' => 'basketball',
                'approved' => true,
            ],
            [
                'name' => 'Chaussures Basketball Jordan',
                'slug' => 'chaussures-basketball-jordan',
                'description' => 'Chaussures de basketball Air Jordan, légendaires et performantes. Support et amorti exceptionnels.',
                'price' => '495.00',
                'stock' => 20,
                'category' => 'basketball',
                'approved' => true,
            ],
        ];

        foreach ($products as $prodData) {
            $existingProduct = $this->em->getRepository(Product::class)->findOneBy(['slug' => $prodData['slug']]);
            if (!$existingProduct) {
                $product = new Product();
                $product->setName($prodData['name']);
                $product->setSlug($prodData['slug']);
                $product->setDescription($prodData['description']);
                $product->setPrice($prodData['price']);
                $product->setStock($prodData['stock']);
                $product->setCategory($categoryEntities[$prodData['category']]);
                $product->setIsApproved($prodData['approved'] ?? true);
                $this->em->persist($product);
            }
        }

        $this->em->flush();

        $output->writeln('');
        $output->writeln('Done! Data seeded successfully.');
        $output->writeln('');
        $output->writeln('Admin credentials:');
        $output->writeln('  Email: admin@sportshop.com');
        $output->writeln('  Password: admin123');
        $output->writeln('');
        $output->writeln('Regular users:');
        $output->writeln('  Email: user@sportshop.com / Password: user123');
        $output->writeln('  Email: ahmed@gmail.com / Password: ahmed123');
        $output->writeln('  Email: sarah@gmail.com / Password: sarah123');
        $output->writeln('  Email: mohamed@gmail.com / Password: mohamed123');
        $output->writeln('');
        $output->writeln('Sellers:');
        $output->writeln('  Email: seller1@sportshop.com / Password: seller123 (Pending approval)');
        $output->writeln('  Email: seller2@sportshop.com / Password: seller123 (Approved)');

        return Command::SUCCESS;
    }
}

