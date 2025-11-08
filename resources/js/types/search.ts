export interface SearchUser {
    id: number;
    username: string;
    email: string;
    display_name: string | null;
    bio: string | null;
    avatar_url: string | null;
    is_verified: boolean;
    is_active: boolean;
}

export interface SearchPost {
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
    media?: Array<{
        id: number;
        post_id: number;
        url: string;
        media_type: string;
        media_order: number;
        created_at: string;
    }>;
}

export interface SearchResponse {
    success: boolean;
    message?: string;
    data?: {
        users?: SearchUser[];
        posts?: SearchPost[];
        users_pagination?: {
            current_page: number;
            last_page: number;
            per_page: number;
            total: number;
        };
        posts_pagination?: {
            current_page: number;
            last_page: number;
            per_page: number;
            total: number;
        };
    };
    error?: string;
    errors?: Record<string, string[]>;
}

