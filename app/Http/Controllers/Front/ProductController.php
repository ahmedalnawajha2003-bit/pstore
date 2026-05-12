<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Product::create(['name' => 'Second Product', 'price' => '12.13' ,'description' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the induding versions of Lorem Ipsum.']);

        // Récupérer tous les produits avec pagination
        $query = Product::with('category')->where('is_active', true);

        // Appliquer le filtre par catégorie si spécifié
        if ($request->has('category_id') && $request->category_id != 'all') {
            $query->where('category_id', $request->category_id);
        }

        // Appliquer le filtre par slug de catégorie
        if ($request->has('category_slug')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category_slug);
            });
        }

        $products = $query->paginate(12)->withQueryString();

        // Récupérer toutes les catégories actives pour le filtre
        $categories = Category::where('is_active', true)->get();

        $transport = Transport::fromDsn('smtp://maildev:1025');
        $mailer = new Mailer($transport);

        /*$email = (new Email())
            ->from('hello@example.com')
            ->to('you@example.com')
            //->cc('cc@example.com')
            //->bcc('bcc@example.com')
            //->replyTo('fabien@example.com')
            //->priority(Email::PRIORITY_HIGH)
            ->subject('Time for Symfony Mailer!')
            ->text('Sending emails is fun again!')
            ->html('<p>See Twig integration for better HTML integration!</p>');

        $mailer->send($email);
        dd($mailer);*/
        return View::make('products.shop', compact('products', 'categories'));
    }

    public function indexTwo(Request $request)
    {
        $products = Product::filter($request->query())->get();

        return response()->json($products);
    }
}
