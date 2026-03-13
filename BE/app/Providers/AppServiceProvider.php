<?php

namespace App\Providers;

use App\Repositories\Contracts\InspectionRepositoryInterface;
use App\Repositories\Contracts\MasterDataRepositoryInterface;
use App\Repositories\Eloquent\InspectionRepository;
use App\Repositories\Eloquent\MasterDataRepository;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(InspectionRepositoryInterface::class, InspectionRepository::class);
        $this->app->bind(MasterDataRepositoryInterface::class, MasterDataRepository::class);
    }

    public function boot(): void
    {
        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::http('bearer')
                );
            });

        // Docs are accessible in local env by default (see RestrictedDocsAccess middleware)
        // In production, gate 'viewApiDocs' must be satisfied (add auth policy in Phase 4)
    }
}
