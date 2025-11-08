export interface LikeResponse {
    success: boolean;
    message?: string;
    data?: {
        is_liked: boolean;
        likes_count: number;
    };
    error?: string;
}

