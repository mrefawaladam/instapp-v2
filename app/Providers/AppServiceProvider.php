<?php

namespace App\Providers;

use App\Domain\Contracts\Repositories\AuthRepositoryInterface;
use App\Domain\Contracts\Repositories\CommentRepositoryInterface;
use App\Domain\Contracts\Repositories\FollowRepositoryInterface;
use App\Domain\Contracts\Repositories\LikeRepositoryInterface;
use App\Domain\Contracts\Repositories\PostRepositoryInterface;
use App\Domain\Contracts\Repositories\SearchRepositoryInterface;
use App\Domain\Contracts\Repositories\UserRepositoryInterface;
use App\Domain\Contracts\Services\AuthServiceInterface;
use App\Domain\Contracts\Services\CommentServiceInterface;
use App\Domain\Contracts\Services\FollowServiceInterface;
use App\Domain\Contracts\Services\LikeServiceInterface;
use App\Domain\Contracts\Services\PostServiceInterface;
use App\Domain\Contracts\Services\SearchServiceInterface;
use App\Domain\Contracts\Services\UserServiceInterface;
use App\Domain\Repositories\AuthRepository;
use App\Domain\Repositories\CommentRepository;
use App\Domain\Repositories\FollowRepository;
use App\Domain\Repositories\LikeRepository;
use App\Domain\Repositories\PostRepository;
use App\Domain\Repositories\SearchRepository;
use App\Domain\Repositories\UserRepository;
use App\Domain\Services\AuthService;
use App\Domain\Services\CommentService;
use App\Domain\Services\FollowService;
use App\Domain\Services\LikeService;
use App\Domain\Services\PostService;
use App\Domain\Services\SearchService;
use App\Domain\Services\UserService;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repository Bindings
        $this->app->bind(
            AuthRepositoryInterface::class,
            AuthRepository::class
        );

        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        $this->app->bind(
            FollowRepositoryInterface::class,
            FollowRepository::class
        );

        $this->app->bind(
            LikeRepositoryInterface::class,
            LikeRepository::class
        );

        $this->app->bind(
            CommentRepositoryInterface::class,
            function ($app) {
                return new CommentRepository(new Comment());
            }
        );

        $this->app->bind(
            PostRepositoryInterface::class,
            function ($app) {
                return new PostRepository(new Post());
            }
        );

        $this->app->bind(
            SearchRepositoryInterface::class,
            SearchRepository::class
        );

        // Service Bindings
        $this->app->bind(
            AuthServiceInterface::class,
            AuthService::class
        );

        $this->app->bind(
            UserServiceInterface::class,
            UserService::class
        );

        $this->app->bind(
            FollowServiceInterface::class,
            FollowService::class
        );

        $this->app->bind(
            LikeServiceInterface::class,
            LikeService::class
        );

        $this->app->bind(
            CommentServiceInterface::class,
            CommentService::class
        );

        $this->app->bind(
            SearchServiceInterface::class,
            SearchService::class
        );

        $this->app->bind(
            PostServiceInterface::class,
            PostService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
