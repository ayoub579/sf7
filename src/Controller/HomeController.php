<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;

use App\Entity\CategorySearch;
use App\Form\CategorySearchType;

use App\Entity\PriceSearch;
use App\Form\PriceSearchType;

use App\Entity\PropertySearch;
use App\Form\PropertySearchType;
use App\Form\ArticleType;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Article;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class HomeController extends AbstractController
{
 #[Route('/', name: 'homepage')]
    public function home(Request $request, ManagerRegistry $doctrine)
    {
        // Création du formulaire
        $priceSearch = new PriceSearch();
        $form = $this->createForm(PriceSearchType::class, $priceSearch);
        $form->handleRequest($request);

        // Récupération du repository
        $repo = $doctrine->getRepository(Article::class);

        // Articles filtrés ou tous les articles
        if ($form->isSubmitted() && $form->isValid()) {
            $minPrice = $priceSearch->getMinPrice();
            $maxPrice = $priceSearch->getMaxPrice();

            $articles = $repo->findByPriceRange($minPrice, $maxPrice);
        } else {
            $articles = $repo->findAll();
        }

        return $this->render('articles/articlesParPrix.html.twig', [
            'form' => $form->createView(),
            'articles' => $articles,
        ]);
    }

   // public function home(ManagerRegistry $doctrine): Response
    //{
    //    $articles = $doctrine->getRepository(Article::class)->findAll();

     //   return $this->render('articles/index.html.twig', [
      //      'articles' => $articles
     //   ]);
   // }

#[Route('/article/save', name: 'article_save')]
public function save(EntityManagerInterface $entityManager): Response
{
    $article1 = new Article();
    $article1->setNom('Article 1');
    $article1->setPrix(1000);

    $article2 = new Article();
    $article2->setNom('Article 2');
    $article2->setPrix(2000);

    $article3 = new Article();
    $article3->setNom('Article 3');
    $article3->setPrix(3000);

    $entityManager->persist($article1);
    $entityManager->persist($article2);
    $entityManager->persist($article3);

    $entityManager->flush();

    return new Response('Articles enregistrés avec succès !');
}



#[Route('/article/new', name: 'new_article', methods: ['GET', 'POST'])]
    public function new(Request $request, ManagerRegistry $doctrine): Response
    {
        $article = new Article();
        $form = $this->createForm(ArticleType::class,$article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $doctrine->getManager();
            $entityManager->persist($article);
            $entityManager->flush();
            return $this->redirectToRoute('homepage');
        }

        return $this->render('articles/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }   


#[Route('/article/{id}', name: 'article_show')]
public function show(ManagerRegistry $doctrine, int $id): Response
{
    $article = $doctrine->getRepository(Article::class)->find($id);

    if (!$article) {
        throw $this->createNotFoundException('Article non trouvé pour l\'id ' . $id);
    }

    return $this->render('articles/show.html.twig', [
        'article' => $article
    ]);
}



#[Route('/article/edit/{id}', name: 'edit_article', methods: ['GET','POST'])]
public function edit(Request $request, ManagerRegistry $doctrine, int $id): Response
{
    $article = $doctrine->getRepository(Article::class)->find($id);

    if (!$article) {
        throw $this->createNotFoundException('Article non trouvé pour l\'id ' . $id);
    }

   $form = $this->createForm(ArticleType::class,$article);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager = $doctrine->getManager();
        $entityManager->flush(); // update automatique

        return $this->redirectToRoute('homepage');
    }

    return $this->render('articles/edit.html.twig', [
        'form' => $form->createView()
    ]);
}




#[Route('/article/delete/{id}', name: 'delete_article', methods: ['GET'])]
public function delete(ManagerRegistry $doctrine, int $id): Response
{
    $entityManager = $doctrine->getManager();
    $article = $entityManager->getRepository(Article::class)->find($id);

    if (!$article) {
        throw $this->createNotFoundException('Article non trouvé pour l\'id ' . $id);
    }

    $entityManager->remove($article);
    $entityManager->flush();

    return $this->redirectToRoute('homepage');
}



 #[Route('/articles/NewCategory', name: 'new_category')]
public function newCategory(Request $request, EntityManagerInterface $entityManager, ManagerRegistry $doctrine): Response
{
    $category = new Category();
    $form = $this->createForm(CategoryType::class, $category);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager->persist($category);
        $entityManager->flush();
        $this->addFlash('success', 'Catégorie créée avec succès !');
        return $this->redirectToRoute('new_category');
    }

    // Récupérer toutes les catégories pour la liste déroulante
    $categories = $doctrine->getRepository(Category::class)->findAll();

    return $this->render('articles/newCategory.html.twig', [
        'form' => $form->createView(),
        'categories' => $categories,
    ]);
}


#[Route('/art_cat', name: 'article_par_cat', methods: ['GET','POST'])]
public function articlesParCategorie(Request $request): Response
{
    $categorySearch = new CategorySearch();
    $form = $this->createForm(CategorySearchType::class, $categorySearch);
    $form->handleRequest($request);

    $articles = [];

    if ($form->isSubmitted() && $form->isValid()) {
        $category = $categorySearch->getCategory();
        if ($category) {
            $articles = $category->getArticles();
        } else {
            $articles = $this->getDoctrine()->getRepository(Article::class)->findAll();
        }
    }

    return $this->render('articles/articlesParCategorie.html.twig', [
        'form' => $form->createView(),
        'articles' => $articles
    ]);
}

#[Route('/art_prix', name: 'article_par_prix')]
 public function articlesParPrix(Request $request)
    {
        // ✅ Ces lignes se mettent ici :
        $priceSearch = new PriceSearch(); // bon objet
        $form = $this->createForm(PriceSearchType::class, $priceSearch);

        $form->handleRequest($request);

        $articles = [];

        if ($form->isSubmitted() && $form->isValid()) {
            $minPrice = $priceSearch->getMinPrice();
            $maxPrice = $priceSearch->getMaxPrice();

            $articles = $this->getDoctrine()
                ->getRepository(Article::class)
                ->findByPriceRange($minPrice, $maxPrice);
        }

        return $this->render('articles/articlesParPrix.html.twig', [
            'form' => $form->createView(),
            'articles' => $articles,
        ]);
    }


}
