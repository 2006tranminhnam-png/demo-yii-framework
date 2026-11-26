<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\ContactForm;
use app\models\LoginForm;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm($this->security);

        if ($model->load($this->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Thank you for contacting us. We will respond to you as soon as possible.',
            );

            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }

    // Bài 2: trang Hello. URL: index.php?r=site/hello&ten=Nam
public function actionHello($ten = 'bạn'): string 
{ 
    return $this->render('hello',['ten'=>$ten]);

}

    // TODO bài 8.1c – BÀI TẬP CODE: viết action "toi" (route site/toi) cho biết ai đang dùng web.
    //   Tự viết hàm actionToi() ngay dưới đây (bắt chước khung của actionHello). Bên trong làm 3 việc:
    //   1. Tạo biến $laKhach, lấy giá trị từ  Yii::$app->user->isGuest
    //   2. Dùng if / else để tạo biến $loiChao:
    //        - là khách        → 'Bạn đang là khách.'
    //        - đã đăng nhập    → 'Xin chào, ' nối với tên đăng nhập  (tên ở: Yii::$app->user->identity->username)
    //   3. render view 'toi', gửi sang 2 biến: laKhach và loiChao
    //   Sau đó sang tạo file views/site/toi.php (xem yêu cầu trong chat).

    public function actionToi(): string 
    {
        $laKhach = Yii ::$app->user->isGuest;
        if($laKhach)
            {
                $loiChao='Bạn đang là khách.';
            }
            else
            {
                $loiChao='Xin chào, ' . Yii::$app->user->identity->username;
            }
        return $this->render('toi', ['laKhach' => $laKhach, 'loiChao' => $loiChao]);
    }
}