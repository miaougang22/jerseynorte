<?php
namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Jersey;

class JerseyFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $jsonPath = __DIR__ . '/data/jerseys.json';

        if (!file_exists($jsonPath)) {
            throw new \Exception("Fichier JSON introuvable : $jsonPath");
        }

        $json = file_get_contents($jsonPath);
        $jerseys = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Erreur JSON : ' . json_last_error_msg());
        }

        foreach ($jerseys as $data) {
            $jersey = new Jersey();
            $jersey->setName($data['name']);
            $jersey->setDescription($data['description']);
            $jersey->setPrice($data['price']);
            $jersey->setStock($data['stock']);
            $jersey->setImageUrl($data['image_url']);

            $manager->persist($jersey);
        }

        $manager->flush();
    }
}