<?php

namespace App\Http\Controllers\Admin;

use App\Models\Comment;
use App\Models\Report;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/details/{report}/comments
 */
class CommentStoreController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var Report $report */
        $report = $this->parameters['report'];
        $body = trim($this->request->form['body'] ?? '');
        $detailUrl = "/admin/details/{$report->id}";

        if($body === '') {
            return Response::redirect($detailUrl)
                ->withErrors(['body' => 'Napište komentář.']);
        }

        Comment::new([
            'report_id' => $report->id,
            'user_id' => Auth::id(),
            'body' => $body,
        ])->save();

        return Response::redirect($detailUrl)->flash('status', 'Komentář přidán.');
    }
}
