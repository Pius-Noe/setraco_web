<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Models\ContactMessage;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\Page;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;

class SiteController extends Controller
{
    public function index()
    {

        $reference = @$_GET['reference'];
        if ($reference) {
            session()->put('reference', $reference);
        }

        $pageTitle = 'Accueil';
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', '/')->first();
        $seoContents = $this->pageSeo(
            'SETRACO — Seed Trade Company · Burundi',
            'SETRACO accompagne les producteurs de semences de qualité au Burundi : production, diffusion et partenariats.'
        );
        return view($this->activeTemplate . 'home', compact('pageTitle', 'sections', 'seoContents'));
    }

    public function pages($slug)
    {
        $page = Page::where('tempname', $this->activeTemplate)->where('slug', $slug)->firstOrFail();
        $pageTitle = $page->name;
        $sections = $page->secs;
        return view($this->activeTemplate . 'pages', compact('pageTitle', 'sections'));
    }

    public function about()
    {
        $pageTitle = 'À propos';
        $seoContents = $this->pageSeo(
            'À propos | SETRACO',
            'Découvrez SETRACO (Seed Trade Company) à Ngozi : notre mission d’accompagnement des producteurs et de diffusion de semences de qualité au Burundi.'
        );
        return view($this->activeTemplate . 'about', compact('pageTitle', 'seoContents'));
    }


    public function contact()
    {
        $pageTitle = 'Nous Contacter';
        $seoContents = $this->pageSeo(
            'Nous contacter | SETRACO',
            'Contactez SETRACO à Ngozi (Burundi) pour les semences, partenariats et accompagnement des producteurs.'
        );
        return view($this->activeTemplate . 'contact', compact('pageTitle', 'seoContents'));
    }


    public function contactSubmit(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required',
        ], [
            'required' => __('Le champ :attribute est obligatoire.'),
            'email' => __('L’adresse e-mail n’est pas valide.'),
            'max' => __('Le champ :attribute ne doit pas dépasser :max caractères.'),
        ], [
            'name' => __('nom'),
            'email' => __('e-mail'),
            'subject' => __('sujet'),
            'message' => __('message'),
        ]);

        if (!verifyCaptcha()) {
            $notify[] = ['error', __('Captcha invalide.')];
            return back()->withNotify($notify);
        }

        $request->session()->regenerateToken();

        ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        $notify[] = ['success', __('Votre message a bien été envoyé. Nous vous répondrons rapidement.')];

        return back()->withNotify($notify);
    }

    public function blog()
    {
        $pageTitle = 'Nos Activités';
        $blogs = Frontend::where('data_keys', 'blog.element')->orderBy('id', 'desc')->paginate(getPaginate());
        $seoContents = $this->pageSeo(
            'Nos activités | SETRACO',
            'Découvrez les activités SETRACO : semences de maïs hybride, accompagnement des producteurs et partenariats au Burundi.'
        );
        return view($this->activeTemplate . 'blog', compact('pageTitle', 'blogs', 'seoContents'));
    }

    public function blogDetails($id, $slug)
    {

        $blog = Frontend::where('id', $id)->where('data_keys', 'blog.element')->firstOrFail();
        $recentBlogs = Frontend::where('data_keys', 'blog.element')->where('id', '!=', $blog->id)->orderBy('id', 'desc')->limit(5)->get();
        $pageTitle = strLimit(__($blog->data_values->title), 45);
        $plainDescription = __(strip_tags((string) $blog->data_values->description_nic));

        $seoContents['keywords']           = $blog->meta_keywords ?? [];
        $seoContents['social_title']       = __($blog->data_values->title);
        $seoContents['description']        = strLimit($plainDescription, 150);
        $seoContents['social_description'] = strLimit($plainDescription, 150);
        $seoContents['image']              = getImage('assets/images/frontend/blog/' . @$blog->data_values->blog_image, '770x570');
        $seoContents['image_size']         = '770x570';
        return view($this->activeTemplate . 'blog_details', compact('blog', 'pageTitle', 'recentBlogs', 'seoContents'));
    }

    public function policyPages($slug, $id)
    {
        $policy = Frontend::where('id', $id)->where('data_keys', 'policy_pages.element')->firstOrFail();
        $pageTitle = $policy->data_values->title;
        return view($this->activeTemplate . 'policy', compact('policy', 'pageTitle'));
    }

    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        if (!$language) $lang = 'en';
        session()->put('lang', $lang);
        return back();
    }

    public function cookieAccept()
    {
        $general = gs();
        Cookie::queue('gdpr_cookie', $general->site_name, 43200);
    }

    public function cookiePolicy()
    {
        $pageTitle = 'Politique relative aux cookies';
        $cookie = Frontend::where('data_keys', 'cookie.data')->first();
        $seoContents = $this->pageSeo(
            'Politique relative aux cookies | SETRACO',
            'Informations sur l’utilisation des cookies sur le site officiel SETRACO.'
        );
        return view($this->activeTemplate . 'cookie', compact('pageTitle', 'cookie', 'seoContents'));
    }

    public function placeholderImage($size = null)
    {
        $imgWidth = explode('x', $size)[0];
        $imgHeight = explode('x', $size)[1];
        $text = $imgWidth . '×' . $imgHeight;
        $fontFile = realpath('assets/font/RobotoMono-Regular.ttf');
        $fontSize = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 175, 175, 175);
        imagefill($image, 0, 0, $bgFill);
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()
            ]);
        }
        $ifExist = Subscriber::where('email', $request->email)->first();
        if (!$ifExist) {
            Subscriber::create([
                'email' => $request->email
            ]);
            return response()->json(['success' => 'Subscribed Successfully']);
        } else {
            return response()->json(['error' => 'Already Subscribed']);
        }
    }

    public function maintenance()
    {
        $pageTitle = 'Maintenance Mode';
        $general = gs();
        if ($general->maintenance_mode == Status::DISABLE) {
            return to_route('home');
        }
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->first();
        return view($this->activeTemplate . 'maintenance', compact('pageTitle', 'maintenance'));
    }

    /**
     * Page-level SEO overrides merged with global seo.data in partials/seo.
     */
    private function pageSeo(string $socialTitle, string $description, array $extra = []): array
    {
        return array_merge([
            'social_title' => $socialTitle,
            'description' => $description,
            'social_description' => $description,
            'meta_description' => $description,
        ], $extra);
    }
}
