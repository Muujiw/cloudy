<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectDashboardToSlug
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         // Récupérer l'identifiant (ici 2) depuis l'URL
         $id = $request->route('id');

         // Rechercher le slug correspondant dans la base de données en utilisant l'identifiant
         $slug = \App\Models\Subfolders::where('id', $id)->value('slug');
 
         // Vérifier si un slug correspondant a été trouvé
         if ($slug) {
             // Rediriger vers le slug correspondant
             return redirect("/dashboard/{$slug}");
         }
 
         // Si aucun slug correspondant n'est trouvé, continuer normalement
         return $next($request);
    }
}
