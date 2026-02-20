<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Venue;
use App\Entity\Event;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Create sample users
        $user1 = new User();
        $user1->setEmail('john@example.com');
        $user1->setFirstName('John');
        $user1->setLastName('Doe');
        $user1->setPassword($this->passwordHasher->hashPassword($user1, 'password123'));
        $user1->setRoles(['ROLE_USER']);
        $manager->persist($user1);

        $user2 = new User();
        $user2->setEmail('jane@example.com');
        $user2->setFirstName('Jane');
        $user2->setLastName('Smith');
        $user2->setPassword($this->passwordHasher->hashPassword($user2, 'password123'));
        $user2->setRoles(['ROLE_USER']);
        $manager->persist($user2);

        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('User');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_USER']);
        $manager->persist($admin);

        // Create sample venues
        $venue1 = new Venue();
        $venue1->setName('Grand Central Hall');
        $venue1->setAddress('123 Main Street, Downtown');
        $venue1->setCapacity(500);
        $manager->persist($venue1);

        $venue2 = new Venue();
        $venue2->setName('Riverside Convention Center');
        $venue2->setAddress('456 River Road, Waterfront District');
        $venue2->setCapacity(1000);
        $manager->persist($venue2);

        $venue3 = new Venue();
        $venue3->setName('Museum of Modern Art');
        $venue3->setAddress('789 Art Avenue, Cultural Quarter');
        $venue3->setCapacity(300);
        $manager->persist($venue3);

        $venue4 = new Venue();
        $venue4->setName('Tech Park Auditorium');
        $venue4->setAddress('321 Innovation Drive, Tech Zone');
        $venue4->setCapacity(800);
        $manager->persist($venue4);

        // Create sample events
        $event1 = new Event();
        $event1->setTitle('Annual Tech Conference 2026');
        $event1->setDescription('Join industry leaders for a day of innovation, learning, and networking. Featuring keynote speeches from top tech executives and interactive workshops.');
        $event1->setStartDate(new \DateTime('2026-03-15 09:00:00'));
        $event1->setEndDate(new \DateTime('2026-03-15 17:00:00'));
        $event1->setPrice(99.99);
        $event1->setMaxAttendees(750);
        $event1->setStatus('scheduled');
        $event1->setVenue($venue4);
        $manager->persist($event1);

        $event2 = new Event();
        $event2->setTitle('Spring Art Exhibition Opening');
        $event2->setDescription('Experience contemporary art works from emerging artists. A celebration of creativity and cultural diversity featuring paintings, sculptures, and digital installations.');
        $event2->setStartDate(new \DateTime('2026-04-01 18:00:00'));
        $event2->setEndDate(new \DateTime('2026-04-01 21:00:00'));
        $event2->setPrice(25.00);
        $event2->setMaxAttendees(250);
        $event2->setStatus('scheduled');
        $event2->setVenue($venue3);
        $manager->persist($event2);

        $event3 = new Event();
        $event3->setTitle('Business Networking Summit');
        $event3->setDescription('Connect with entrepreneurs, investors, and business professionals. Network drinks and speed networking sessions included.');
        $event3->setStartDate(new \DateTime('2026-03-20 16:00:00'));
        $event3->setEndDate(new \DateTime('2026-03-20 20:00:00'));
        $event3->setPrice(45.00);
        $event3->setMaxAttendees(400);
        $event3->setStatus('scheduled');
        $event3->setVenue($venue1);
        $manager->persist($event3);

        $event4 = new Event();
        $event4->setTitle('World Music Festival');
        $event4->setDescription('A celebration of global musical traditions featuring live performances from international artists, cultural food from around the world.');
        $event4->setStartDate(new \DateTime('2026-05-10 12:00:00'));
        $event4->setEndDate(new \DateTime('2026-05-10 23:00:00'));
        $event4->setPrice(75.00);
        $event4->setMaxAttendees(800);
        $event4->setStatus('scheduled');
        $event4->setVenue($venue2);
        $manager->persist($event4);

        $event5 = new Event();
        $event5->setTitle('Charity Gala Dinner');
        $event5->setDescription('An elegant evening supporting local charities. Fine dining, live entertainment, and silent auction.');
        $event5->setStartDate(new \DateTime('2026-04-25 19:00:00'));
        $event5->setEndDate(new \DateTime('2026-04-25 23:30:00'));
        $event5->setPrice(150.00);
        $event5->setMaxAttendees(200);
        $event5->setStatus('scheduled');
        $event5->setVenue($venue1);
        $manager->persist($event5);

        $event6 = new Event();
        $event6->setTitle('Product Launch: NextGen Solutions');
        $event6->setDescription('Be the first to see our revolutionary new product lineup. Exclusive previews, demonstrations, and special launch day offers.');
        $event6->setStartDate(new \DateTime('2026-03-30 10:00:00'));
        $event6->setEndDate(new \DateTime('2026-03-30 12:00:00'));
        $event6->setPrice(0.00);
        $event6->setMaxAttendees(500);
        $event6->setStatus('scheduled');
        $event6->setVenue($venue4);
        $manager->persist($event6);

        $manager->flush();
    }
}
