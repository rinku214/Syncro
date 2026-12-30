<?php get_header(); ?>

<section class="p-hero">
    <div class="p-hero__inner inner">

        <div class="p-hero__contents">

            <div class="p-hero__content">
                <p class="p-hero__SitTitle">Syncro</p>
                <h1 class="p-hero__title">チームのタスクを<br class="o-br__pc">全て可視化</h1>
                <h3 class="p-hero__subtitle">Syncroはチーム内での円滑なタスク管理、共有、整理を目的とし、アプリ内で直感的に行えます。</h3>

                <div class="p-hero__app">
                    <div class="p-hero__review">
                        <span class="p-hero__review-Apple">
                            <img src="<?php echo get_template_directory_uri(); ?>/public/assets/img/Apple-icon.svg" alt="Apple" width="26px" height="24px" fetchpriority="high" loading="eager">
                        </span>
                        <span class="p-hero__review-Android">
                            <img src="<?php echo get_template_directory_uri(); ?>/public/assets/img/Android-icon.svg" alt="Android" width="26px" height="24px" fetchpriority="high" loading="eager">
                        </span>
                        123000 + ★★★★★ 件のレビュー
                    </div>

                    <div class="p-hero__button">
                        <a href="#" class="c-button__download">今すぐダウンロード</a>
                        <a href="#" class="c-button__login">ログイン</a>
                    </div>
                </div>
            </div>

            <div class="p-hero__image"><img src="<?php echo get_template_directory_uri(); ?>/public/assets/img/SyncroApp-image.webp" alt="アプリ画像" fetchpriority="high" loading="eager" width="350px" height="350px"></div>
        </div>

    </div>
</section>

<div class="c-demo__banner">
    <div class="c-demo__banner--check">×</div>
    <div class="c-demo__banner--text">このサイトは実在しないサイトです</div>
</div>
<style>
    main {
        position: relative;
    }

    .c-demo__banner {
        position: fixed;
        bottom: 3%;
        right: 0%;
        z-index: 9999;
        display: block;
        background: #fff;
        border: 1px solid #000000;
        color: #000;
        font-size: 14px;
        text-align: center;
        padding: 5px 10px;
        max-width: 100%;
        width: fit-content;
        border-radius: 5px 0px 5px 5px;
    }

    .c-demo__banner--check {
        position: absolute;
        top: -21px;
        right: -1px;
        background: #fff;
        font-size: 20px;
        width: 20px;
        height: 20px;
        text-align: center;
        align-items: center;
        display: flex;
        justify-content: center;
        cursor: pointer;
    }

    .c-demo__banner--text {
        -webkit-user-select: none;
        user-select: none;

    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const banner = document.querySelector('.c-demo__banner');
        const closeButton = document.querySelector('.c-demo__banner--check');

        closeButton.addEventListener('click', function() {
            banner.style.display = 'none';
        });
    });
</script>

<section class="p-worries" id="worries">
    <div class="p-worries__inner inner">

        <h1 class="p-worries__title c-section__title">チーム内で<br>こんなお悩みありませんか？</h1>

        <div class="p-worries__items">

            <div class="p-worries__item">
                <div class="p-worries__item-ravel">課題1</div>
                <div class="p-worries__item-title">計画が見えない</div>
                <div class="p-worries__item-text">誰が何をしているか見えず自分の優先順位がわからない</div>
            </div>

            <div class="p-worries__item">
                <div class="p-worries__item-ravel">課題2</div>
                <div class="p-worries__item-title">共有がうまくいかない</div>
                <div class="p-worries__item-text">報告・連絡に時間が奪われ肝心の作業が進まない</div>
            </div>

            <div class="p-worries__item">
                <div class="p-worries__item-ravel">課題3</div>
                <div class="p-worries__item-title">状況整理が難しい</div>
                <div class="p-worries__item-text">タスクの漏れや期限直前のミス発覚が防げない</div>
            </div>

        </div>
    </div>
</section>

<section class="p-features" id="features">
    <div class="p-features__inner inner">

        <h1 class="p-features__title c-section__title">Syncroが<br><span class="o-accent-color">そんな問題を解決いたします！</span></h1>

    </div>

    <div class="p-features__items">

        <div class="p-features__item">

            <div class="p-features__item-content">
                <div class="p-features__item-head">
                    <div class="p-features__item-function">機能<span class="p-features__item-number">01</span></div>
                    <div class="p-features__item-ravel">プロジェクト管理</div>
                </div>

                <div class="p-features__item-title">
                    管理しやすい+拡張性のあるダッシュボードで<br>
                    <span class="o-accent-color p-features__item-title--font-size">
                        必要なタスクの<br>
                        共有が簡単に・すぐにわかる
                    </span>
                </div>
                <div class="p-features__item-text">
                    直感的に触ることのできる、自由度の高いダッシュボードが用途に応じて、用意されています。自分でダッシュボードをカスタマイズすることが可能になっているので、使いやすい形を作ることが可能です。
                </div>
            </div>

        </div>

        <div class="p-features__item">

            <div class="p-features__item-content">
                <div class="p-features__item-head">
                    <div class="p-features__item-function">機能<span class="p-features__item-number">02</span></div>
                    <div class="p-features__item-ravel">プロジェクト全体の計画</div>
                </div>

                <div class="p-features__item-title">
                    一気に共有可能なカレンダーのおかげで<br>
                    <span class="o-accent-color p-features__item-title--font-size">
                        優先度を適切に判断し<br>
                        情報の漏れを防ぐ
                    </span>
                </div>
                <div class="p-features__item-text">
                    優先度に応じて色や、マークをつけることが可能なおかげで、チーム内で同じ優先度を持つことにより、情報の漏れや遅れを防ぐことが可能です。また不要なタスクを可視化することにも繋がります。
                </div>
            </div>

        </div>

        <div class="p-features__item">

            <div class="p-features__item-content">
                <div class="p-features__item-head">
                    <div class="p-features__item-function">機能<span class="p-features__item-number">03</span></div>
                    <div class="p-features__item-ravel">リソースの可視化</div>
                </div>

                <div class="p-features__item-title">
                    自分のリソースを可視化することで<br>
                    <span class="o-accent-color p-features__item-title--font-size">
                        無理なタスク分配をなくし<br>
                        効率を上げる
                    </span>
                </div>
                <div class="p-features__item-text">
                    自分のリソースを可視化することにより、無理なタスクの割り当てを無くし効率的にタスクをこなすことが可能です。特定の人への負担集中を防ぎ、プロジェクトを健全なペースで成功へ導きます
                </div>
            </div>

        </div>

        <div class="p-features__item">

            <div class="p-features__item-content">
                <div class="p-features__item-head">
                    <div class="p-features__item-function">機能<span class="p-features__item-number">04</span></div>
                    <div class="p-features__item-ravel">使いやすいUI</div>
                </div>

                <div class="p-features__item-title">
                    直感的にわかりやすいUiを採用しているので<br>
                    <span class="o-accent-color p-features__item-title--font-size">
                        初めてでもわかりやすく<br>
                        簡単に使うことが可能
                    </span>
                </div>
                <div class="p-features__item-text">
                    マニュアル不要の直感的なデザイン。初めての方でも迷うことなく、チーム全体の生産性を最大化します。様々なツールと連携が可能なので、利便性を高め、チームの生産性を最大化します。
                </div>
            </div>

        </div>

    </div>

</section>

<section class="p-usage" id="usage">
    <div class="p-usage__inner inner">

        <h1 class="p-usage__title c-section__title">多種多様なダッシュボードで<br class="o-br__pc">全てのプロジェクトをやりやすく</h1>

        <div class="p-usage__cards">

            <div class="p-usage__card">

                <div class="p-usage__text">
                    <div class="p-usage__head">思考をクリアに</div>
                    <h1 class="p-usage__card-title">思考と同じ速さでタスクを書き出す</h1>
                    <h2 class="p-usage__card-subtitle">Syncroは長年の経験や挑戦により、思考の整理を加速させるため改良を重ねてきました。多様な言語に対応し、タスクを瞬時に把握・整理します。</h2>
                </div>

                <div class="p-usage__video"><video src="<?php echo get_template_directory_uri(); ?>/public/assets/video/App.mp4" autoplay loop muted playsinline></video></div>

            </div>

            <div class="p-usage__card">

                <div class="p-usage__text">
                    <div class="p-usage__head">誰にでもわかりやすく</div>
                    <h1 class="p-usage__card-title">マニュアルの要らない直感的なUI</h1>
                    <h2 class="p-usage__card-subtitle">Syncroは可能な限り効率を落とさないために、誰でもわかりやすいUIを研究し、誰もが機能の全てを使うことを目標に改善を続けています。</h2>
                </div>

                <div class="p-usage__video"><video src="<?php echo get_template_directory_uri(); ?>/public/assets/video/UI.mp4" autoplay loop muted playsinline></video></div>


            </div>

            <div class="p-usage__card">

                <div class="p-usage__text">
                    <div class="p-usage__head">自分の状況を共有</div>
                    <h1 class="p-usage__card-title">リソース管理で全体の効率を上げる</h1>
                    <h2 class="p-usage__card-subtitle">自分のリソースを簡単・わかりやすく共有することで、プロジェクト全体の効率を上げることが可能です。プロジェクトを健全なペースで成功へ導けます。</h2>
                </div>

                <div class="p-usage__video"><video src="<?php echo get_template_directory_uri(); ?>/public/assets/video/Resource.mp4" autoplay loop muted playsinline></video></div>

            </div>

            <div class="p-usage__card">

                <div class="p-usage__text">
                    <div class="p-usage__head">チームワークを整える</div>
                    <h1 class="p-usage__card-title">チームのタスクをカレンダーに表示</h1>
                    <h2 class="p-usage__card-subtitle">チーム内でのタスクの管理や状況を一覧・共有することが可能なカレンダーを搭載しているので、タスクの共有を効率的にミスを少なくおこなうことができます。</h2>
                </div>

                <div class="p-usage__video"><video src="<?php echo get_template_directory_uri(); ?>/public/assets/video/Calendar.mp4" autoplay loop muted playsinline></video></div>

            </div>

        </div>

    </div>
</section>

<section class="p-pricing" id="pricing">
    <div class="p-pricing__inner inner">

        <h1 class="p-pricing__title c-section__title">利用可能な料金プラン</h1>

        <div class="p-pricing__cards">

            <div class="p-pricing__card">
                <div class="p-pricing__card-title">Freeプラン</div>

                <div class="p-pricing__card-price">0<span class="p-pricing__card-price--color">JPY /月</span></div>

                <ul class="p-pricing__card-texts">
                    <li class="p-pricing__card-text">共有カレンダーへの投稿制限</li>
                    <li class="p-pricing__card-text">3件のチームへ参加可能</li>
                    <li class="p-pricing__card-text">タスクのリマインド</li>
                    <li class="p-pricing__card-text">ダッシュボードの拡張制限</li>
                </ul>
            </div>

            <div class="p-pricing__card p-pricing__card--pro">
                <div class="p-pricing__card-title">Proプラン</div>

                <div class="p-pricing__card-price">3000<span class="p-pricing__card-price--color">JPY /月</span></div>

                <ul class="p-pricing__card-texts">
                    <li class="p-pricing__card-text">共有カレンダーへの無制限投稿</li>
                    <li class="p-pricing__card-text">無制限のチームへ参加</li>
                    <li class="p-pricing__card-text">ダッシュボードの拡張無制限</li>
                    <li class="p-pricing__card-text">過去1年の履歴閲覧</li>
                    <li class="p-pricing__card-text">無制限のチーム制作</li>
                    <li class="p-pricing__card-text">AIアシスタント利用（500回/月）</li>
                </ul>
            </div>

            <div class="p-pricing__card">
                <div class="p-pricing__card-title">Businessプラン</div>

                <div class="p-pricing__card-price">5000<span class="p-pricing__card-price--color">JPY /月</span></div>

                <ul class="p-pricing__card-texts">
                    <li class="p-pricing__card-text">Proプランと同等以上のアクセス</li>
                    <li class="p-pricing__card-text">メンバーにプランの共有が可能</li>
                    <li class="p-pricing__card-text">詳細なチームアクティビティログ</li>
                    <li class="p-pricing__card-text">チームの役割＆許可設定</li>
                    <li class="p-pricing__card-text">過去無制限の履歴閲覧</li>
                    <li class="p-pricing__card-text">請求と支払いの一元化</li>
                    <li class="p-pricing__card-text">AIアシスタント利用（1500回/月）</li>
                </ul>
            </div>

        </div>

        <button class="p-pricing__button">今すぐ利用する</button>

    </div>
</section>

<section class="p-faq" id="faq">
    <div class="p-faq__inner inner">

        <h1 class="p-faq__title c-section__title">よくあるご質問</h1>

        <div class="p-faq__items">

            <div class="p-faq__item">
                <div class="p-faq__item-Q">初めてでもうまく使えますか？</div>
                <div class="p-faq__item-A">はいSyncroでは初めてでも全ての機能を使えるよう、UIに改善を重ねていますので、問題なくご利用いただけます。</div>
            </div>

            <div class="p-faq__item">
                <div class="p-faq__item-Q">カレンダーは何人まで閲覧可能ですか？</div>
                <div class="p-faq__item-A">プランによって異なりますが、Proプラン以上の場合は無制限で閲覧・編集可能です。</div>
            </div>

            <div class="p-faq__item">
                <div class="p-faq__item-Q">AIアシスタントはどのようなことができますか？</div>
                <div class="p-faq__item-A">AIアシスタントは、ユーザーの入力に基づいて自動的に応答を生成し、タスクの管理や予定の調整など、さまざまなサポートを提供します。</div>
            </div>

            <div class="p-faq__item">
                <div class="p-faq__item-Q">ダッシュボードの色などは変えられますか？</div>
                <div class="p-faq__item-A">はい、ダッシュボードの色やデザインはユーザーの好みに合わせてカスタマイズできます。</div>
            </div>

            <div class="p-faq__item">
                <div class="p-faq__item-Q">学生割引などはありますか？</div>
                <div class="p-faq__item-A">はい、学生の方には特別割引が適用されます。詳細はお問い合わせください。</div>
            </div>

        </div>

    </div>
</section>

<?php get_footer(); ?>