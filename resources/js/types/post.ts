export interface PostMedia {
    id: number;
    post_id: number;
    url: string;
    media_type: string;
    media_order: number;
    created_at: string;
}

export interface Post {
    id: number;
    user_id: number;
    caption: string | null;
    visibility: 'public' | 'followers' | 'private';
    location: string | null;
    is_deleted: boolean;
    created_at: string;
    updated_at: string;
    likes_count?: number;
    is_liked?: boolean;
    user?: {
        id: number;
        username: string;
        display_name: string | null;
        avatar_url: string | null;
        is_verified: boolean;
    };
    media?: PostMedia[];
}

export interface CreatePostData {
    caption?: string;
    visibility: 'public' | 'followers' | 'private';
    location?: string;
    images: File[];
}

export interface UpdatePostData {
    caption?: string;
    visibility?: 'public' | 'followers' | 'private';
    location?: string;
    images?: File[];
}

export interface PostResponse {
    success: boolean;
    message?: string;
    data?: {
        post?: Post;
        posts?: Post[];
        pagination?: {
            current_page: number;
            last_page: number;
            per_page: number;
            total: number;
        };
    };
    error?: string;
    errors?: Record<string, string[]>;
}

