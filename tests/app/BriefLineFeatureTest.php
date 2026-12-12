<?php

namespace Tests\App;

use App\Database\Seeds\BriefLineSeeder;
use App\Models\NewsModel;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * End-to-end feature tests for BriefLine CodeIgniter 4 routes, auth, and CRUD.
 *
 * @internal
 */
final class BriefLineFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = BriefLineSeeder::class;

    public function testHomeDisplaysPublishedArticlesOnly(): void
    {
        $newsModel = new NewsModel();
        $newsModel->insert([
            'title'       => 'Unpublished Draft Story',
            'description' => 'Should not appear on homepage.',
            'content'     => 'Draft body content.',
            'category'    => 'Science',
            'image'       => '',
            'status'      => 'draft',
        ]);

        $result = $this->get('/');
        $result->assertOK();
        $result->assertSee('New Telescopes Capture Clearer Deep-Space Views');
        $result->assertSee('Clean Wind Power Expands Across Regional Grids');
        $result->assertDontSee('Unpublished Draft Story');
    }

    public function testUserSignupLoginAndLogoutFlow(): void
    {
        $signup = $this->post('/signup', [
            csrf_token()       => csrf_hash(),
            'name'             => 'Reader One',
            'email'            => 'reader@example.com',
            'password'         => 'secret123',
            'confirm_password' => 'secret123',
        ]);
        $signup->assertRedirectTo('/login');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail('reader@example.com');
        $this->assertNotNull($user);
        $this->assertSame('user', $user['role']);

        $login = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'email'      => 'READER@example.com',
            'password'   => 'secret123',
        ]);
        $login->assertRedirectTo('/');
        $login->assertSessionHas('user_name', 'Reader One');

        $home = $this->withSession(['user_name' => 'Reader One'])->get('/');
        $home->assertOK();
        $home->assertSee('Welcome, Reader One');

        $logout = $this->withSession(['user_name' => 'Reader One'])->get('/logout');
        $logout->assertRedirectTo('/login');
    }

    public function testAdminRoutesRequireAdminSession(): void
    {
        $this->get('/admin')->assertRedirectTo('/admin/login');
        $this->get('/admin/news')->assertRedirectTo('/admin/login');
        $this->get('/admin/news/create')->assertRedirectTo('/admin/login');
    }

    public function testAdminLoginRejectsRegularUserAndAcceptsAdmin(): void
    {
        $userModel = new UserModel();
        $userModel->insert([
            'name'     => 'Normal User',
            'email'    => 'normal@example.com',
            'password' => password_hash('pass1234', PASSWORD_DEFAULT),
            'role'     => 'user',
        ]);

        $denied = $this->post('/admin/login', [
            csrf_token() => csrf_hash(),
            'email'      => 'normal@example.com',
            'password'   => 'pass1234',
        ]);
        $denied->assertRedirect();
        $this->assertFalse(session()->has('admin_name'));

        $allowed = $this->post('/admin/login', [
            csrf_token() => csrf_hash(),
            'email'      => 'admin@briefline.local',
            'password'   => 'admin123',
        ]);
        $allowed->assertRedirectTo('/admin');
        $allowed->assertSessionHas('admin_name', 'BriefLine Admin');
    }

    public function testAdminCanCreatePublishEditAndDeleteNews(): void
    {
        $adminSession = [
            'admin_id'   => 1,
            'admin_name' => 'BriefLine Admin',
        ];

        $create = $this->withSession($adminSession)->post('/admin/news/store', [
            csrf_token()  => csrf_hash(),
            'title'       => 'Solar Battery Breakthrough',
            'description' => 'Grid-scale storage improves efficiency.',
            'category'    => 'Clean Energy',
            'content'     => 'Researchers demonstrated higher efficiency solar battery cells.',
        ]);
        $create->assertRedirectTo('/admin/news');

        $newsModel = new NewsModel();
        $created   = $newsModel->where('title', 'Solar Battery Breakthrough')->first();
        $this->assertNotNull($created);
        $this->assertSame('draft', $created['status']);

        $articleId = (int) $created['id'];

        // Guests cannot read draft articles, admins can preview them
        $this->get('/article/' . $articleId)->assertNotFound();
        $adminPreview = $this->withSession($adminSession)->get('/article/' . $articleId);
        $adminPreview->assertOK();
        $adminPreview->assertSee('Solar Battery Breakthrough');

        // Publish the article
        $update = $this->withSession($adminSession)->post('/admin/news/update/' . $articleId, [
            csrf_token()  => csrf_hash(),
            'title'       => 'Solar Battery Breakthrough Updated',
            'description' => 'Updated grid-scale storage description.',
            'category'    => 'Clean Energy',
            'content'     => 'Updated full article content for solar battery breakthrough.',
            'status'      => 'published',
        ]);
        $update->assertRedirectTo('/admin/news/edit/' . $articleId);

        // Published article is now visible publicly
        $publishedView = $this->get('/article/' . $articleId);
        $publishedView->assertOK();
        $publishedView->assertSee('Solar Battery Breakthrough Updated');

        // Delete the article
        $delete = $this->withSession($adminSession)->post('/admin/news/delete/' . $articleId, [
            csrf_token() => csrf_hash(),
        ]);
        $delete->assertRedirectTo('/admin/news');
        $this->assertNull($newsModel->find($articleId));
    }
}
