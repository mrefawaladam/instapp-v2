export interface ProfileData {
    bio?: string;
    avatar_url?: string;
    avatar?: File | null;
    display_name?: string;
    username?: string;
}

export interface ProfileResponse {
    success: boolean;
    message?: string;
    data?: {
        user: User;
        is_following?: boolean;
        followers_count?: number;
        following_count?: number;
    };
}

export interface User {
    id: number;
    username: string;
    email: string;
    display_name?: string;
    bio?: string;
    avatar_url?: string;
    is_active: boolean;
    is_verified: boolean;
    created_at: string;
    updated_at: string;
}

