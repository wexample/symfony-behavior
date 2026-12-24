<?php

namespace Wexample\SymfonyBehavior\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Wexample\SymfonyBehavior\Service\BehaviorCatalogRegistry;
use Wexample\SymfonyHelpers\Controller\AbstractController;

/**
 * A catalog described to the editor drawing its trees (symfony-behavior-ds),
 * by its name (`?name=`), in the reader's language: read by a program, for a
 * signed-in reader of the page holding the editor.
 */
#[Route(path: '_behavior/', name: 'behavior_')]
final class BehaviorCatalogController extends AbstractController
{
    final public const string ROUTE_CATALOG = 'catalog';

    #[Route(path: self::ROUTE_CATALOG, name: self::ROUTE_CATALOG, methods: AbstractController::ROUTE_OPTIONS_METHOD_ONLY_GET, options: AbstractController::ROUTE_OPTIONS_ONLY_EXPOSE)]
    public function catalog(Request $request, BehaviorCatalogRegistry $registry): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED');
        $name = (string) $request->query->get('name');

        if (! $registry->has($name)) {
            throw new NotFoundHttpException(sprintf('No behavior catalog « %s ».', $name));
        }

        return new JsonResponse($registry->get($name)->describe());
    }
}
