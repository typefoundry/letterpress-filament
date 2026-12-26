<Style>
    .page { padding: 40px 16px; background-color: #f4f4f5; }
    .brand { padding: 0 0 20px; }
    .initial { width: 36px; height: 36px; padding: 0; background-color: {{ $brand->strong }}; border-radius: 10px; text-align: center; }
    .initial-text { margin: 0; font-size: 17px; line-height: 36px; font-weight: 700; color: #ffffff; }
    .brand-name { padding: 0 0 0 12px; }
    .name { margin: 0; font-size: 16px; line-height: 36px; font-weight: 700; color: #18181b; }
    .card { gap: 20px; padding: 40px; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 16px; }
    .title { font-size: 26px; line-height: 34px; font-weight: 700; color: #18181b; }
    .line { font-size: 16px; line-height: 26px; color: #3f3f46; }
    .cta { padding: 14px 28px; background-color: {{ $brand->strong }}; border-radius: 10px; font-size: 16px; font-weight: 700; color: #ffffff; }
    .code { padding: 24px 12px; background-color: {{ $brand->soft }}; border-radius: 12px; text-align: center; }
    .code-text { margin: 0; font-size: 40px; line-height: 48px; font-weight: 700; letter-spacing: 0.18em; color: #18181b; }
    .small { gap: 6px; padding: 24px 0 0; }
    .fine { font-size: 13px; line-height: 20px; color: #71717a; }
    .url { color: #52525b; word-break: break-all; }
    @media (max-width: 600px) {
        .page { padding: 20px 12px !important; }
        .card { padding: 28px 22px !important; }
        .title { font-size: 23px !important; line-height: 30px !important; }
        .code-text { font-size: 34px !important; line-height: 42px !important; }
    }
    @media (prefers-color-scheme: dark) {
        .page { background-color: #1f1f23 !important; }
        .card { background-color: #2b2b30 !important; border-color: #3f3f46 !important; }
        .name, .title, .code-text { color: #fafafa !important; }
        .line { color: #e4e4e7 !important; }
        .code { background-color: {{ $brand->softDark }} !important; }
        .fine, .url { color: #b4b4bd !important; }
    }
</Style>
