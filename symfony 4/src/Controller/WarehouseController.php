<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Warehouse;
use App\Form\ProductType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class WarehouseController extends AbstractController
{
    #[Route('/warehouse', name: 'warehouse_index')]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        // Обрабатываю форму добавления нового товара на выбранный склад
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($product);
            $em->flush();

            $this->addFlash('success', 'Товар успешно добавлен на склад!');
            return $this->redirectToRoute('warehouse_index');
        }

        // Загружаю из базы все склады и все товары
        $warehouses = $em->getRepository(Warehouse::class)->findAll();
        $products = $em->getRepository(Product::class)->findBy([], ['id' => 'DESC']);

        return $this->render('warehouse/index.html.twig', [
            'warehouses' => $warehouses,
            'products' => $products,
            'form' => $form,
        ]);
    }
}
