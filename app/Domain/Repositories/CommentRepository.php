<?php

namespace App\Domain\Repositories;

use App\Domain\Contracts\Repositories\CommentRepositoryInterface;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;

class CommentRepository extends BaseRepository implements CommentRepositoryInterface
{
    public function __construct(Comment $model)
    {
        parent::__construct($model);
    }

    /**
     * Get comments for a post
     */
    public function getByPostId(int $postId, bool $includeReplies = true)
    {
        $query = $this->model
            ->with(['user'])
            ->notDeleted()
            ->where('post_id', $postId);

        if ($includeReplies) {
            $query->with(['replies.user']);
        }

        return $query->orderBy('created_at', 'asc')->get();
    }

    /**
     * Get top-level comments for a post
     */
    public function getTopLevelByPostId(int $postId, int $perPage = 15)
    {
        return $this->model
            ->with(['user', 'replies.user'])
            ->notDeleted()
            ->topLevel()
            ->where('post_id', $postId)
            ->orderBy('created_at', 'asc')
            ->paginate($perPage);
    }

    /**
     * Get replies to a comment
     */
    public function getReplies(int $commentId)
    {
        return $this->model
            ->with(['user'])
            ->notDeleted()
            ->where('parent_comment_id', $commentId)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Soft delete a comment
     */
    public function softDelete(int $id): bool
    {
        $comment = $this->find($id);

        if (!$comment) {
            return false;
        }

        return $comment->update(['is_deleted' => true]);
    }

    /**
     * Get comment with relations
     */
    public function findWithRelations(int $id): ?Comment
    {
        return $this->model
            ->with(['user', 'post', 'parent', 'replies.user'])
            ->notDeleted()
            ->find($id);
    }
}

