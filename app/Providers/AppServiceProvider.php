<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Media;
use App\Models\Course;
use App\Models\University;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Spatie\Menu\Laravel\Menu;
use Spatie\Menu\Laravel\Link;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

use View;

class AppServiceProvider extends ServiceProvider
{
    private $footerMenu = [
        'javascript:void(0)' => 'Events',
        '/blog/' => 'Blogs',
        'javascript:void(0)' => "Awards & Recognitions",
        '/about-us' => 'About Us',
        '/contact-us' => "Contact Us",
    ];

    private $universities;
    private $courses;
    private $primaryMenu;
    private $student = [];
    public function register()
    {
        //

        App::singleton('courses', function () {
            return $this->courses;
        });

        App::singleton('universities', function () {
            return $this->universities;
        });
        $this->primaryMenu = array(
            array(
                'url' => '/about-us',
                'name' => "About Us",
            ),
            array(
                'url' => '/gallery',
                'name' => "Gallery",
            ),
            array(
                'url' => '/blog',
                'name' => "Read & Learn",
            ),
            array(
                'url' => '/contact-us',
                'name' => "Contact Us",
            ),
        );

        App::singleton('primaryMenu', function () {
            return $this->primaryMenu;
        });

        App::singleton('universities', function () {
            return $this->universities;
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Menu::macro('main', function () {
            return Menu::new([
                Link::to('/', 'Home'),
                Link::to('/about', 'About'),
            ]);
        });


        Paginator::useBootstrap();

        View::composer('*', function ($view) {

            // Header Menu

            $primaryMenu[url('contact-us')] = "Contact";
            $primaryMenu[url('gallery')] = "Gallery";

            $view->with('primaryMenu', $this->primaryMenu);

            $media = Media::orderBy('created_at', 'desc')->get();
            $view->with('media', $media);

            if (request()->filled('university')) {
                $universitySlugOrName = request()->get('university');
                $univ = University::where('status', "1")
                    ->where(function($query) use ($universitySlugOrName) {
                        $query->where('slug', $universitySlugOrName)
                              ->orWhere('name', $universitySlugOrName);
                    })->first();

                if ($univ && !empty($univ->courses)) {
                    $courseIds = json_decode($univ->courses, true);
                    if (is_array($courseIds)) {
                        $this->courses = Course::where('status', "1")
                            ->whereIn('id', $courseIds)
                            ->get();
                    } else {
                        $this->courses = collect();
                    }
                } else {
                    $this->courses = Course::where('status', "1")
                        ->whereHas('universities', function ($query) use ($universitySlugOrName) {
                            $query->where('slug', $universitySlugOrName)
                                  ->orWhere('name', $universitySlugOrName);
                        })->get();
                }
            } else {
                $this->courses = Course::where('status', "1")->get();
            }
            $this->universities = University::where('status', "1")->where('visibility', "1")->orderBy('name', 'asc')->get();

            $view->with('courses', $this->courses);
            $view->with('universities', $this->universities);
            $view->with('footerMenu', $this->footerMenu);


            $subjects = Subject::where('status', "1")->get();
            $view->with('subjects', $subjects);



            $user = Auth::user();
            $view->with('user', $user);

            // Get User
            $loggedInUser = Auth::user();
            $view->with('loggedInUser', $loggedInUser);

            if ($loggedInUser) {
                $roles = $loggedInUser
                    ->roles
                    ->pluck('name');
                $roles = implode(",", json_decode($roles));
                $view->with('roles', ucfirst($roles));
            }
        });
    }
}
