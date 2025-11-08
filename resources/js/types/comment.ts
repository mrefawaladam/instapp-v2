export interface Comment {
    id: number;
    post_id: number;
    user_id: number;
    parent_comment_id: number | null;
    content: string;
    is_deleted: boolean;
    created_at: string;
    updated_at: string;
    user?: {
        id: number;
        username: string;
        display_name: string | null;
        avatar_url: string | null;
        is_verified: boolean;
    };
    replies?: Comment[];
}

export interface CreateCommentData {
    content: string;
    parent_comment_id?: number | null;
}

export interface UpdateCommentData {
    content: string;
}

export interface CommentResponse {
    success: boolean;
    message?: string;
    data?: {
        comment?: Comment;
        comments?: Comment[];
    };
    error?: string;
    errors?: Record<string, string[]>;
}

