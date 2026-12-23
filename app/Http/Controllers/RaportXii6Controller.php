<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RaportXii6Controller extends Controller
{
    private const DARK_BG_URL = 'https://lh3.googleusercontent.com/gg/AATV_T6Olni5tVlRMPQqomjcFsuyfE-znc2a7DNl4_QiryMNVZqBD4kg6WI2MW9F6TQv8NVkXc6RV1MkWukjUf6oeylajnocAjh_LXex0woXKSazuwU6vvpZFNyirRlHAClv5Gb3O69TPTEn-ZpBnqlcRUTrgcqb7EF7oRJzy95dagfjUzzzHqOnRKPLbcWKGXFlgWxK6xHGyjxKmFmlWT9vAX8iNq9XKpOBeUlua1R9sjKZvOLjmnf8I4yLSwAwOvH0Sfj2XKWPJhlO-yg5Y2GsysjB9eTs333nW_c=s0';

    private const LIGHT_BG_URL = 'https://lh3.googleusercontent.com/gg/AATV_T4iO-NSOumKqVpNSazZPSCPVkBX1JAu7Q1uKYmqntmgYtiqU1ZIhUJoCohxWOmI4vrSwqCXvp6DdT-qJSQwP6TvAP11zm-174M3T7KLAXbiO4d_V5DApP2t-sGfE0gUxbsFfkS2H2-F4RBERbChmpBxyKQRwgU25kjposr89xN0J-sa0VrDi0S4QKfcQuA74zfiZJJFCAC5HFHXXcGa01-bQR7MgwO_H_UpQS97B7FDTHJv2TbRzMZTZIJoBGjVzS_3BWw5F0CAR6bBzKRWfr4mQwcNVRXpvMg=s0';

    private const FALLBACK_SCHOOL_LOGO_URL = 'https://lh3.googleusercontent.com/gg/AATV_T6faUIFGPnlApKDlyty9x36bFbtg13dDwqivqIl4-5Huibe4ZNJQ2FMGvytqC5me20CqeXkM6NFPyq3TqpGwqh6eM7Djt-XgumQ5_KntzhqIwnQfFDA0UiZqpxtfNMdfWJTToRiJu5KTNxefJnwG7hqUTewmmX-gz1tCm39o3Fvb_QXfOmYtat05vB6YS9yUo-G3hJ3lhbeR_PbEksdtaUUGmgjR8nKkZZdrcq-7AhfufA5AUrHt0hq6vRTqASj_1-6QB-g1_2Q43MmutuFMzzYH5UMVtb4igXs2QfIER1ahK6Mp9iZGhBGcmnIkKC1HvBIFquPA1HTYOSpcYX10oF_=s0';

    private const CLASS_LOGO_URL = 'https://lh3.googleusercontent.com/gg/AATV_T7LC9kWYKlF1QzL2k2zdZdBkR6l65ynlqPMj6eYAzerm2AIGO0o_RxzHnys0Ik4mVgu7bc9to7CB2IEmKRVco4MH_jaT3x8JaGHA-jFHVUJVW-J2db4_MUq10NXxoeGvgnvPPUik8G5XNwo4L4Dveq8aZZD4dO-qveEVe_xKGdd4NKhJDInfemImOxwxIJODChJtFH-_FgGOZhNpEPaPi9Ikpe6YDEFgTVHDdQ6yHjZmfYwnGGQk9BMIXH3SoPkEySa_8c2R4xxb6bMAwjEbre_tep0gboVgXE=s0';

    private const FALLBACK_TEACHER_PHOTO_URL = 'https://lh3.googleusercontent.com/gg/AATV_T7oVzJeiJ3t_BAyhxQrNxteCLwouT3Q01AKY3RJOgkzrbbv316O6IsYVo1cX1Wicg8U2BAML6NKMV4GuKn3Q_3TQEHOS1g1aFu-Wdaj17wRvQUKXBSEcZtQeO-lt78-idj-BJ31-yi0lGD7OUHj2UdwfH9IAYUXkt3ohzgp8lSmEAqTSM3hgSu1mNLI7qUR32rRy1QlT08ypg_BCIAZuNiiQUk8U8izAPK15QuW1ffuXh2bGZgn0hjlu-GkHwVZ09omFmTUNmcg4MwsJ-5iVSCKbwqZgdcNpGe9RpLpTUvEI-T7ux0b4zAlwquRFuNpRf4Zsaz5rUuUkmjI4_jUYgwW=s0';

    public function __invoke(): Response
    {
        $assets = [
            'dark_bg' => self::DARK_BG_URL,
            'light_bg' => self::LIGHT_BG_URL,
            'school_logo' => $this->localAssetOrFallback('assets/gtk2026/profile/logo-sman4.png', self::FALLBACK_SCHOOL_LOGO_URL),
            'class_logo' => self::CLASS_LOGO_URL,
            'teacher_photo' => $this->localAssetOrFallback('assets/gtk2026/profile/nizar.webp', self::FALLBACK_TEACHER_PHOTO_URL),
        ];

        return response()->view('raport.xii6', [
            'assets' => $assets,
            'topRankingsFirst' => $this->topRankingsFirst(),
            'topRankingsSecond' => $this->topRankingsSecond(),
            'studentGallerySlides' => $this->studentGallerySlides(),
        ])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    private function localAssetOrFallback(string $relativePath, string $fallbackUrl): string
    {
        if (is_file(public_path($relativePath))) {
            return asset($relativePath);
        }

        return $fallbackUrl;
    }

    /**
     * @return list<array{rank: string, name: string, total: string, average: string, parallel: string, highlight: bool, rank_color: string, name_weight: string}>
     */
    private function topRankingsFirst(): array
    {
        return [
            ['rank' => '1', 'name' => 'Regina Salsabila Rahman', 'total' => '1355', 'average' => '96,79', 'parallel' => '15', 'highlight' => true, 'rank_color' => '#ca8a04', 'name_weight' => '700'],
            ['rank' => '1', 'name' => 'Sherin Oktaviani Musalamah', 'total' => '1355', 'average' => '96,79', 'parallel' => '15', 'highlight' => true, 'rank_color' => '#ca8a04', 'name_weight' => '700'],
            ['rank' => '3', 'name' => 'Irsha Aditya Dwi Januansyah', 'total' => '1354', 'average' => '96,71', 'parallel' => '18', 'highlight' => false, 'rank_color' => '#0284c7', 'name_weight' => '600'],
            ['rank' => '4', 'name' => 'Reindrata Malvino Aprilyan', 'total' => '1350', 'average' => '96,43', 'parallel' => '23', 'highlight' => false, 'rank_color' => '#475569', 'name_weight' => '400'],
            ['rank' => '4', 'name' => 'Zayyin Al Haura Rahmaniah', 'total' => '1350', 'average' => '96,43', 'parallel' => '23', 'highlight' => false, 'rank_color' => '#475569', 'name_weight' => '400'],
        ];
    }

    /**
     * @return list<array{rank: string, name: string, total: string, average: string, parallel: string, highlight: bool, rank_color: string, name_weight: string}>
     */
    private function topRankingsSecond(): array
    {
        return [
            ['rank' => '6', 'name' => 'Syifa Ummu Zahra', 'total' => '1332', 'average' => '95,14', 'parallel' => '60', 'highlight' => false, 'rank_color' => '#0284c7', 'name_weight' => '600'],
            ['rank' => '7', 'name' => 'Rana Aditya', 'total' => '1326', 'average' => '94,71', 'parallel' => '81', 'highlight' => false, 'rank_color' => '#0284c7', 'name_weight' => '600'],
            ['rank' => '8', 'name' => 'Risvi Aulia Pratiwi', 'total' => '1322', 'average' => '94,43', 'parallel' => '96', 'highlight' => false, 'rank_color' => '#0284c7', 'name_weight' => '600'],
            ['rank' => '9', 'name' => 'Agil Rahmatdi', 'total' => '1321', 'average' => '94,36', 'parallel' => '100', 'highlight' => false, 'rank_color' => '#475569', 'name_weight' => '400'],
            ['rank' => '10', 'name' => 'Irzha Ratu Nadia Ruhiat', 'total' => '1320', 'average' => '94,29', 'parallel' => '105', 'highlight' => false, 'rank_color' => '#475569', 'name_weight' => '400'],
        ];
    }

    /**
     * @return list<array{
     *     id: string,
     *     title: string,
     *     background: string,
     *     card_background: string,
     *     card_flex: string,
     *     rows: list<list<array{alt: string, label: string, photo: string}>>
     * }>
     */
    private function studentGallerySlides(): array
    {
        return [
            [
                'id' => 'slide9b',
                'title' => 'Profil Siswa Kelas XII 6 (1–10)',
                'background' => '#f8fafc',
                'card_background' => '#ffffff',
                'card_flex' => '1 1 0',
                'rows' => [
                    [
                        [
                            'alt' => 'Adi Rian Permana',
                            'label' => 'Adi Rian Permana',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T6-pK_gLg5SVfLvCLW6NiWSG5lPsIz-7f-R5NlDXvEjWLq6P0vsIMUJJKA7SCKb9_XIBUZfFm-Ijzayc3D8SRQVIDbXUG19iQXzQxURvpoBQIh9tDRxRoJRiPQ807qFhZD5L3mmsz7oBgrW7YDmsRCrwuJBUd7pSQG5ndIJ2LAIhypdfR36CL_TIUvM0kLCNHVz7Ci4a19ja_Liq3OSXZXrmVCT2OqjZll7Vqsr5l3N0kPmhqUz0qBViRFUltTjUvGzge5_3Fp_W5zxnUliKKLQuwcxD77vB2A=s0',
                        ],
                        [
                            'alt' => 'Agil Rahmatdi',
                            'label' => 'Agil Rahmatdi',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4u5nre-duzuiYpKsrYfckjpjUQTYqFXR8wMrrv3YCl4gGZ2-8_QEyb3wUmFQzRx-JLgy2uusW3n1Nuhh-fZnGCO35cPq-NJXIDpauz-1jEFdCO-w4JXNFFpjl89Z_nHNXCuYLq0CZoowzKSZvCkoRC61swEYDEgsDw7MkvNDStOh5P_ZalVmgNQ3U0mEWQKCVO3YIYSFWj5MHzIMnu_TMPU0Ab7qQenh_Q9S8QfpfRZrdkTWGB5ss2StJsCtCXyNK0cnp91M5jAIVgtNQSBv4skoY7lQ8ZDKY=s0',
                        ],
                        [
                            'alt' => 'Almira Aqeela Humaira',
                            'label' => 'Almira Aqeela H.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4XR2HuWvoxu8Ar9IiCuGeF39qouqIzAHYCEV0dbYTN4K_zIB5n3cCR1FgKMxzXBx49no_6OThXYPYoAGwFXaDh_1D3470R-Va-_Z-OTqctRY2ktfEd74BASxICzvo9QfSg-SifhvOlha3SeVb2VRSYqaSgGMRrj3HwQuyDnRkJhpDxWICJBF7nLwqry6OMTqgisV_NBUP61HnfvQ535Pi6il1oK32OV7-4kNjxCujpQRRYdI0ukPDFq6GW1ZOcqySLWXm2-Utlbo_yFFObCZIoVcuEDQy8fw=s0',
                        ],
                        [
                            'alt' => 'Altira Afwa Fairuzia',
                            'label' => 'Altira Afwa Fairuzia',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T5fMRZbp6GMaXOyYLnSJxkaAA8EY9v42IjK95LsUFQQK9jNkJ1gyoTYQsy3GPjoONvwEJDRD5vkzf0t3w7iQwaOT_xkWn_xFE5RlDk2HIdDR9XgzKRlM_Wo3W-2U_5DzgUE_DUoGlxjSRAN2L-c1j7b1O0fICPj6zlw3pHaQNx_ziUNefs8mardbj7mNEm17wTEkFiG8eFwiVSMmMmizG9qW8-pbU1QGj6djt_dXFPXUTBaEi8N35ZXmoPcPjTD3P7HCiqymIlrV2nLSbEYQDUQ4gTalsv1Cg=s0',
                        ],
                        [
                            'alt' => 'Alvin Candra Saputra',
                            'label' => 'Alvin Candra S.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T5atMtL8fjcXkhffNOxitPRnac7Dcw5r6WFJxcoZhInphN0MF5Jd0g_QwI_0Bt53WrSLmDItAFglo-zmnD0RQ6s3a0gVDAbLPPpjfUgTNa0ekFCXRrqjfTpHZxqWIF3w3_WIIV9-x6rAcq5EDanLMbdFhm_4ZZ7Yq4uy2VyVuSwUkWlZxm0RxQfoeC51nmDlPSao1sLwmm96Sb5Ok35Orl_vtB1bP_ABBpuxfCARYNeByzv9-a0SD8csw6ybJ3A46GIYj-mtiFTkqQYmM0JJNh5ymprCBsjR2E=s0',
                        ],
                    ],
                    [
                        [
                            'alt' => 'Andy Noer Hakim',
                            'label' => 'Andy Noer Hakim',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T6Vxxd6LbIM6eVl0jEvVtKWfxW85w1b4Miqv7UAqj_IVOvTbM7U6taZb-h1oiTsBDDqag0A-A6lHP5smSWQKhVECQEd9lUGqip3_AddAUFhUUEVgL7wP4tf8fAG90ecUmXjwV6z8m7jArDRzZ4_VKWWGdCnJWSL5Hwu821dcKTqNPBDdr7zX6dfkyrH670tJIr-uQc-fGs3pN0ipEgBm-XOLL6EIwcWOtgmwoRx7NL6yWfQpDJvAUWjcJV6hik2fv-RFqcV-FDcGgDsOvwj2uGQvBqf86cmcA=s0',
                        ],
                        [
                            'alt' => 'Annisa Nurul Muslimah',
                            'label' => 'Annisa Nurul M.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4PUfjPVxwV_RhyrpEGoQNlEY8Zz2NMnLAXkAWjnnWJZtx-iKJEJ01V92WWlQueUjfF0FW0eAQFyaE5suD_RbDp2ZzhnxxHw-iMEVgNZJo8vVWEQHPBTaAVEcSgbwgXJksAeyTSRoLf3Wq52csL46ai3YMzcBXde9pL0_OaeTDrpc3Ew0EFvJUfwIE35ucMlUPbtYiU7KhijlBe1-ml4_9OwIPdLBwWEXyvj3LykCGh40jX4IJnN3vTnk7YMci1IDN-VIn1B7tSLiYNPLFeJ5uPqbf6O6pCmz4=s0',
                        ],
                        [
                            'alt' => 'Archie Muhammad L',
                            'label' => 'Archie Muhammad L.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T6V28QoXwkYrqJsTT8wmJnle5Al4XWHrRXCQGQj9skPfUKr9rwFB_4PJudNOnA29sfSX6i7fpNzI_bG6WYDcOBNi2okpzhSTp3QoNnJn2a97E0djqnR2LipEjQHL6zfI9u_eRsv1Px1xC19dRtiBhhCTmIh-wAaejXuoXat73FGzqIZRrMGW0GJEBJbvatwPgxbCRHe5yxKoTt2V9bU_ta6cFwgYfU2Le_0dUsQRqajlfk_pG3EYejpo-hEGU5yy7UIEpriu5XHtkZQNC5vNhx53hoqoB3W_FU=s0',
                        ],
                        [
                            'alt' => 'Bunga Nirmala',
                            'label' => 'Bunga Nirmala',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T5CNqUpT9mU01mZ4rn9KPeFdC5lpmU6uF1_YFL1Tx-3pC34aQ6Ejb2TBoC1HHDpV-KY9Ba5_dHGDP6YR5gob2_QkC_Cxen_CcnWYY0uEPkSOse79g7YY65HVjCyOTvY2MdZ61nYuKQzwPqEFdTGctyNtONh66kk6pUYKrcUl_l8ZpxSsCAJht8Tg9UeL_9dP_KeidwBI9jnaJw01srvf1dDN08JRGL8QuWAoCXXxAff3cgUV3rZgZ0rUxD5xd8T88IuG3ZrZDvegJ_OpTPiRrOKK0m1nfE_NQ=s0',
                        ],
                        [
                            'alt' => 'Dede Hafid Hafildan',
                            'label' => 'Dede Hafid H.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4ta7mLD5PzALYPxw99iJZpsKsJAiZlspYzQBNUFPF4suXWp_N_IQ_KP63toX6k_d7EPuy7pjgvuhu2ugo1KDw4F676ADp_z_xQf_cMbbXsOT3yfuq5_uRU-E49JYqmJ_aPHn1rycoSFg-4Z4roPGGdncnofsD4nSqrBs5y34sZSErgjxeA32OSe5263Wl2wOTUX8b-IPXphlbOd8qToJXpd9xPzvXJjFVjab_A-dRtC4KmAQKbDgV_fM1OeSiXWrnwSb3Jsvs5kipChmu4z-vc_xiEVOo_jvc=s0',
                        ],
                    ],
                ],
            ],
            [
                'id' => 'slide9c',
                'title' => 'Profil Siswa Kelas XII 6 (11–20)',
                'background' => '#ffffff',
                'card_background' => '#f8fafc',
                'card_flex' => '1 1 0',
                'rows' => [
                    [
                        [
                            'alt' => 'Dewanda Kirana',
                            'label' => 'Dewanda Kirana',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T7VbqOlwJatOmGeA7BTaQ5PCPJ_vUOvAtR3K4lyP4FQLAZQs61dTnDR5fCuspYWUtK1mbplGZBPTSuLSl_U2XEleD3TzgOJfHc77lq4D4j8M6736rxLRiZmRfA3O07VZ-01kKrQ0eN0Peu8ifvuYRA9Yoo7WN9NRjTf4sgwMhSdFWdvjL_DEzQe0KRUF3FBWOJpOaNbEbrgGgVDxLD-_YyhxSMiJqAkfYetUTP0SlUgp1WfVdtuCel7WiGscESfAyWZRv4k09y5cVNGCQHYnYMoZSVkBLlveyg=s0',
                        ],
                        [
                            'alt' => 'Faiq Fadlun Laiq',
                            'label' => 'Faiq Fadlun Laiq',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T5xitKpm_ePIBmrq8YHwAPwVkqv7tdr3jiZ4DPFqNrsM3oZyAhlxKp4imAElldIo_vJngOUt9k8082vtwNdVMbwWsVapYEaZ3XXx4lSxG0kxZtT6U9Ua340pSvjxOWIuiWVxXCb_ZM3LGHQwgSolSfOYnkiLqltlhHgHrckId7jQXTobHd_dY4QMh0pypVyshxSi-waj_N0uUqaEKn2U1GXrtzLY8HGKMepxxbkPmp3WrTygk0SUviWydg8dwRiVPTOclaMx34OJrmsINq-sbfB0WwnGAM_gYk=s0',
                        ],
                        [
                            'alt' => 'Fairuz Zalfa Naurel',
                            'label' => 'Fairuz Zalfa N.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T5nIitYSVm2RqfpTTnMFrqeQUEjc9RHUSnJRM15RsYcihu6o5sccAp4QsU2IOe6A2s6fGLdHDbUDwWnEo2LCUbue0E5inF9tDqKBIAoiznmpn0lpevjMuINs-OBQFXlLovuBIlLLzwHcrG2WTGKR9JJoh5KmLYjMRa6J3eoF9p8X49bHksfN1gaMlgmKoU1fIjSlEt5nSeIwb5O6EKO6Igw0vckC9kaTXtUKcIHn-9GFeO2Gko7MfbJf79I79_KArHESNb91_l_ZYTEratzDmkzGZlV7CmRXjQ=s0',
                        ],
                        [
                            'alt' => 'Irsha Aditya Dwi Januansyah',
                            'label' => 'Irsha Aditya Dwi J.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T7tsxYZv4fzTrTiygbFcDt5W4_b01NRvv1n0Afn_JR3Q8pAqye_KL536QlRKUBNp1kM6YZ2sRdc_5uhM94amM_OaRNPXPrQRlO1Ht1vb7UE9NilpZ3Eo-hxNN1KdMC8F79eCCqfZZmOKuSiCTuDj1jQ1_5wyj5Iayjedrsj3DDSAPPaewepnr5o4HhIS3wjmGrx0iiPmpUEFEYZbpfDOK83GSLwqyl8ucbAdXAUaIxZoW2S7HgPe2n2aoWkYx0A9tfjUQ64YwUWOwgtzEDDJ1zjSzLUG-2O8BQ=s0',
                        ],
                        [
                            'alt' => 'Irzha Ratu Nadia R',
                            'label' => 'Irzha Ratu Nadia R.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T51N_2QYfagyXPueyfn3fXXOKg40Uz_kK5TBZ4em3oFapjyMd5se7YxuklVhkzDWYuTENE2eLI64nyfBfKhjpUa63dg5i0qjL5Y92LfMNcR54wP1iPAFzboErRLh-Qj3i7MD6WeyWYVE-N5j-aoyHSTcGBzBF3cMwPm6qOC1vIAMxPIDoPBrCjVAeR25e3jhlkqnKoj0jkxXmpWaKQzkBg3OBoAa9Xo-dR9CjJLsle5fGoQkUfBaq1ry6huR0VVSXfVXdGsbPuwA3VNKovB4lxtfcRY5vn6FFM=s0',
                        ],
                    ],
                    [
                        [
                            'alt' => 'Julianti Destiana',
                            'label' => 'Julianti Destiana',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T6avZLzxwugFuUxxffKqZs5jX34r82GIEhCzZTu1vzoJxkOQzH83VQQL6IqUmSP7GR31htF-ryxERYfCCrWDrgfDw9hMB38Bjs6pxCRfRZyiGVxpWuVrf5zNAXBoWhhhCf0gmfnkZexBVm0TKr8Zum1yiXuMT72oZ6EnH_azvxaGEVE5J8iXDsfKuxOVPBiVP1moRdEqqITcWcHPdebt31VAstzUtcKdkwgaJJ0pzlk72K-2aQmRbiZfoiUBWaaraCHygAJ3PRiYUj05iVcox9tUNn6rYECVzI=s0',
                        ],
                        [
                            'alt' => 'Lingga Kanza Alea',
                            'label' => 'Lingga Kanza Alea',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4tufRHom9vLcE7s0r3E2f5sJgPau_nVXfZoNaTkqB-zyc1iCvPhWVVGWzAkWIhCr3qDo0LLUk58rhMIXPB8y6--cPKmYBAV8dLhLr2rqbXGuC9zEQItjN9pgn4yBTvABzRCNGwOxsWns5yY-xv1nbp1I3lkTRx3MfFu8X7WVGvtiOtZgtH5nwZZlwg1-XgUcUtrcK1j9hMogMlEyAflMIV2drWIa1R87WIzxzlXD0q3OFQF8nWtFK_H5difvagl4VXVR9_Z70V4CBx1dXA5fUwoH60LnI924g=s0',
                        ],
                        [
                            'alt' => 'Lintang Kirani Devi',
                            'label' => 'Lintang Kirani D.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4Ky29KUCC189VHwUS44GfmXqvw_uh6YOrAQs710d1aQVHMIokAzGvZjthNY3nG6qaTw1Hd8lXVxcfVx1tcxlfwRQRVuYCmzDWAL1B_KPHQs88wE0Ln8Imvhtj0LFpZ2sKZSgnBL2rsFKqUmauVzsNc247vJKp3CVKe3hOV_xAlrLrFrsym2Ew12YLoQmd9dSf71PxLbGq2FMd4WADWdfEUADQV5zbznq9yJ4zqQHIItG8_yJ8JsU4dRtnq0cVZ3U9n7InwG2pRaEZhzF5r9UntiZ6gapafmCY=s0',
                        ],
                        [
                            'alt' => 'Mochammad Bintang Alfahrizi',
                            'label' => 'Moch. Bintang A.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T7viReMHegq5m2KrEngEBmt9KWMEO_vm5si6nnHSGjleCq4fmNk47NVovq8QonZSaZOrm0R99TTs1nQFKN1bag8SRTxpRG5HPod7lDCIc3_-EmyHtxeDbYbKG17fDRA9sex2QMcfQftYG2xflExF47z6M7NlamvbIgSlhdiDEBAR3RrIkalnnXk6CZ0O1CwBfTD7PVBRIxiHaUBJLsbziVM7wlXYr0FqUa14tF_KwZ93sx4VpMOBPY1A5orBq3AWfRyM-96tRyV4ya9HibDOP2m2cHwGq1O8A=s0',
                        ],
                        [
                            'alt' => 'Mohammad Dimitri Al Ghifari',
                            'label' => 'Moh. Dimitri Al G.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T7ET9t__dHhuqXE1sHXzh-wmwvRbmSupMZUziScBhzLMiwqlm_B2HQA7c4qIX7IEkzmsqpAAgqOZsucrlolV42IyHr-QJXI8g6nLfEtvvNzCbLVvxbWaOZ3fNuj6ls1ceDIs9Dng5rUQfZvrJFbHlVilWSKISPfpB6rZT3NSz4P2vziJDVCyybmm1l6FL09O1mgHjDqwyigXABKTeJzB9HSSdeq08LDxLAPLfxEJOsUjyosHbMp_v7qS-YBxsQ-sJ56Wa_G9k-xZP-WEw3ns-LpVZPgelMN0g=s0',
                        ],
                    ],
                ],
            ],
            [
                'id' => 'slide9d',
                'title' => 'Profil Siswa Kelas XII 6 (21–30)',
                'background' => '#f8fafc',
                'card_background' => '#ffffff',
                'card_flex' => '1 1 0',
                'rows' => [
                    [
                        [
                            'alt' => 'Muhamad Ali Marsel Iskandar',
                            'label' => 'M. Ali Marsel I.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T6O4i_3FfcevjbS-9r2PCH8yIaoYQAVJE1J9wfh7tZqlLp-Fj9AjUnRT9K7yV96WTfVpXsGn1Ny3y2G45e1_BRETlI_VTRDC2ffVLtn2wFvsdFEqEoN5j9y7Ioq3z1IYmEeFUz-g_NlhZl1u8_CePgITrWMt41vdupXwks1PqQwt00tu2UBjIQbAa_XnsFBC-0FyPQJICIvmXkoat-3tMs3BAzLdMBjWg_NhApeQtGl-Ev5IBAJIllYZmnMI-4gnODDtTR7UStB81gkeflUD1YdpuA_oHsEBkk=s0',
                        ],
                        [
                            'alt' => 'Muhamad Iksan Ahyani',
                            'label' => 'M. Iksan Ahyani',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4nCg-1pnG1D9YI8360I55T-LgA0-PTu32ZEOxEzARoxw91e6lLgUVmEM-UoFeZmfH6H331_gPeLhlAOXXgtkjRn4HBtuR852MiXPOJJnhCug6TFygusQt-Fg83CWxE7QzQM95Ef8AAbDzt_Jtj8VOvgjvk56mXIzuD2iKrIeS_-pfcbvWEfZhYuQziq0LlEYwx9qAB2b-rhUmSRUS6Xlx8cdThyU5fYhTx8JgapdJCN1j3k8IFWGJ2g_XDdyEZ2pFW3xgZpL6vdUYlIx0W9Ev2-bsQ6KpzdhM=s0',
                        ],
                        [
                            'alt' => 'Najwa Medina Andelis',
                            'label' => 'Najwa Medina A.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T6k9qHqQlDoaOnhhgljefFToVtGO008cy9-7vckGvvsgjKPOFq-_EMmVEkE__7FoCNuFSvEHQYfvitJhIeu_y-hXQ8_eJL4kOX4lfnoVTFxk6YGlo2bplwMK8N3Zte5pusZlSCG0euXeo4FyLWBq3Waq37nNsdls0982wZl245x6jS_p94vR9PiVDgOPwSvGPwNPK0Bp2kq1QyAJasdFEtQsKhuzV0twOWGWvmj2V8WK8SnS2ltNUoxN7bqkg6cMhcb2NVBbX2jMgNw8v55rx_yQ5HTuulsJS4=s0',
                        ],
                        [
                            'alt' => 'Natalia Putri',
                            'label' => 'Natalia Putri',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T5hYhPTe0JXxboLJW5ZXOHcbitIseLbaH8UmfQNlyzUESF7GFiBdRxMvvKDcpadWeajb4pg9PuuWhWvPb0mmk3sFyYp87tGgXg25zKg8LwkUxwDbhKkJoA3CR0sPMRrmBqovdNmA7FXz6KFxisrnvCb1rvNNCihxyrc27xiopASvCGS6MlQaZzD8YWNoBw-GOCML2nutOBCwFBFwqXhhOIADRzKP9YJzNJe4Y-HCcTS22mSKqE145gj9ykPU_6J0O_HFem7vdnFPK2AHphecZNdpi1hPQLOMBc=s0',
                        ],
                        [
                            'alt' => 'Nikolas Ramdan Prasetyo',
                            'label' => 'Nikolas Ramdan P.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T5C3kLY4b0CwF-hRbMMrs-0CUjQwwcwbKvYvj_J0iwYTvbBCAaULeauh5k6s1VaIhMcHcYv5p5Sh66Hzn6lln7Pk-top8tbTZzmyUwZEGomXdQgpEuUrOR2zDqBVv93W0u_FfKkU12fQBAT6JxTNduRnGgsPxK8Df8D2Of13XESpAkpsJ9HlRBUq-QMDa2yz8NIFh23XTvWbX_IAn6XLjTp7ffBkSIxr5ly2AxVCWKv1czfy0H7lrMjtiuaC_uWetyHDJXEZ6GIMON9RpQFXOPq31S9Ytf793w=s0',
                        ],
                    ],
                    [
                        [
                            'alt' => 'Rana Aditya',
                            'label' => 'Rana Aditya',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T7GwYyH-J-rYxbSdzj8vxs3t-ceArR9OeX9RU2NcVvBIqfT_qahBvvwB0iLccExmz1SW_qEJd648Sm7BNVuhxkEXJzw-J1eJ0gkvmJ3avoHs6HoKRp5wT67MlDq0b2Z-K2O7jkiqJS5kw1crLvRHwx-l9E7BtI9DpuiCL3QN88VZQaAw3f18_dEf8ReIcQFplc2mCIX6r4fNMqSW1JjIok2z_HEROW81rkaQ2ZT4zVmNk6VkBqiQfLAmP2GtrFLDOG78L6q32Oi72iAfV_Ka9kjwNGuLRHcbko=s0',
                        ],
                        [
                            'alt' => 'Regina Salsabila Rahman',
                            'label' => 'Regina Salsabila R.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4PlwcV2dpKS572K0BpOgDkgEz0o2c9EDg049LDJZAbrfPHMais-KMeLmwzpneXEGssNgeBFKc-w4lRcwN6yh3P5vGa9PjOjy1Rdof22pAW_4o4Q-AurNztB_7RhVwCBIxZ8rbQ2Qgjh0ySWt9uGZrLhhnsiuMqy7UENUsYsFm_1LQN-N7XOTSRVXytkeb7zI0Zvtch3qe-rZ7bF6rgUylWYeBykSiBwSMd3TmrplXIegAw8ZdgAqj4XtzBbcTGbd5LXRaBH3kOM4TFDlZOHBw_dhpY0f_N1vo=s0',
                        ],
                        [
                            'alt' => 'Reindrata Malvino Apriliyan',
                            'label' => 'Reindrata Malvino',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T7wJddaJjY34EMF56Kf8TINS4g62s8DSB_Zy2sos2fRJdC4gFvBv-8RbITGD4rhbvY7A-TGSV3jvQJlC0fcWooXW6nUJ1TV7n1nmXKxqvBvEpfXBAxZLjRP0v9gzzSJq_mOpu3K0AY1PHcsp4R1Xd9GPCS3Hye5NKYuK9u2ITaE8SWCDLWWatwBxFYa3x1bmLubnzSdjxzLSPCMvkMG7tfBWKba9R-m6ZZXhmtmcxgvvub1eCGxBD0nVtZyoDPx9eL0VJX_K9jSnSc8EV1CGIPCXvkdIOUccAI=s0',
                        ],
                        [
                            'alt' => 'Rifki Nur Abdilah Setiawan',
                            'label' => 'Rifki Nur Abdilah',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T6HQpozlc4BA_Wdeu0M9_yT9gXGDK1brxa1NUx4wM045AFHr1ANSksVvI1kF2dxy9SY9MZz2xG-trgSUeh5RXW_0gx4oOMMp_VgPdOV7e3oQuSzCvj17JwRc7t2U8cHPSMNSnkuRaX6PzsqQ7u0G4Y-_zolJSjBb65bglpev3IWEfOtZYH85c-6aZnV6DS7ADPouMjN4DpnxFscushXdOwJCfFAnfciUiH1v_cM5kN00ZpD7DvBBkogyp7kIRjyynRhW4DYJSxWM9-rNFtpoauI7TRVel46hXo=s0',
                        ],
                        [
                            'alt' => 'Risvi Aulia Pratiwi',
                            'label' => 'Risvi Aulia Pratiwi',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T7YFzSbxS9A2VrGFBn1SmvdUQu5TAfdMuOQ8LoXjPWeGqos7I8ne2Cvo-O9GzT4MDXFvTu02ZJS585VEgrUQJyzV2PbfzDOH2LbxenEV-40yMs_DalsARXmLg7mIfDiOt62QADWzIIqBVv8GL_-sfY4_d9eQvyv2f3jaC_RPwumsT5OuuOZwjGlN-ziO1EfsAOmtqKwVpjTOd57jFdBZR3BJR70LeewxvK0rjoNwSgRwmXpw2ZF_5AeQTHCJdKE_uLP2GYMkqM7zX0csamUsRMQObovau38dw=s0',
                        ],
                    ],
                ],
            ],
            [
                'id' => 'slide9e',
                'title' => 'Profil Siswa Kelas XII 6 (31–37)',
                'background' => '#ffffff',
                'card_background' => '#f8fafc',
                'card_flex' => '0 0 216px',
                'rows' => [
                    [
                        [
                            'alt' => 'Sarah Aprilia',
                            'label' => 'Sarah Aprilia',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T6BM39d0prNPmXsj6GyAX7_Uiy68DfqjCf8TgP_EB4ONgQ_KOZTD_tVz9tK2PH2dnkze0ci0Ezf8zP6tixlsRzM2GFu5rQWUlL4RuO0H-ajtP5GLtZZUUzszzHyVTCCkaASgpYCOCJCWD5ASmzVZet-QzLomsv369DlWuJFTjL2w5UDFtrZWPdvkSxHz9_DsjJQDfsQJoCchbY9u4seRSvjjE0Bp036CJPprxl0XOjByt-EA7gQRwqSn-HnEcAHSDTRL5NAl_xh9tgPFvG3nRO-RJmvpxuLpew=s0',
                        ],
                        [
                            'alt' => 'Sherin Oktaviani Musalamah',
                            'label' => 'Sherin Oktaviani M.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4tBbz_cAkiFIMTQZt5BWEUdSKwvpet1WcE0sk3Ycx0KUe6Mh5WYcHzvAI6sLmJ1IoqGids2m9RoTBHHe3Pv_ztWIkpz8C3eLBW6ade5wsYNIOAa9-q_B8UniU0KtUD9kJI2L8n0bfGrFZwMsw2isojN0VdMfNshAGFtyBnZpRMY7OqbBynboyHisfTjI3FIwoMoexnYHUpn1iQuo3jRdufRVeB-g2dimBleVCJJKDMvbta2ZBVOeC7UEFp78UbPw0Glmq8Yl7PeOxC_ih5FKVrGUVLg-ph3hI=s0',
                        ],
                        [
                            'alt' => 'Syifa Ummu Zahra',
                            'label' => 'Syifa Ummu Zahra',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T455UDzS9gLpnG4jmPFgXKCM3N41nC8sIcDRu1m9QUgsUefpa_BJhbjDTWxaOf8BAbVElw4uWeSIeUCid4IfIDjNN64-y9-U94MGSDX65rh78RwecJDqehS-zbBxB5Lif1JtyMcR1f-ATVHX8mcB_qNkYXtmyIeOBqwqCaklQkuWPcO_DEJOiG3EiusUImyRqCyypwtR2jLOPL0sToDBw3Rxjwm6k9nPEylyvIgcZn5iFGVo-MXQfpZs4Ynewec12Hazk5twoUMendfmJhrsQ5GAkq_Z-RyAzI=s0',
                        ],
                        [
                            'alt' => 'Vahri Vaozi',
                            'label' => 'Vahri Vaozi',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4and1eI3poynZG2VqKIS-Jf915hbKSDMXLwqyTtI3pSAnWiGdAPEJx9P7u6WzBmv1HjHOExHwgt3slxJOUqHFCMpnHo2yyTL-1gDzgbyXaybccVimGCiJF0wwgkvid1GP-GlDhpqexpSBByhuidXuxnlwao6HsFUOJbjBuhLIqUAkXayzXh21RCl0-U-8kLdW8L9Sjh10WH9JWqJNHXu_KTnFZvQ00oO7ltxd1LUGZBqVHZvbpZ_7hQ1zHualuwPzVpdRDLolj3AnW-7e24V3foJx42MDCLpM=s0',
                        ],
                    ],
                    [
                        [
                            'alt' => 'Wahyu Dimas Syah Putra',
                            'label' => 'Wahyu Dimas S. P.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T68dqR2azSW-mi6nWJox7dp0LiyuSuVBGMdh8kOOmKAbX3IWhUOPlN_AkVsSvYH0NXeEDEs8YkLXKw-LMXt3NwYhwEW2A-lgVI7XVMouh77Ftpo1BGHu7ilMBncdApTT2ece2g3WbzPlPPKr72iS0F_yV1oTDNv8lk4rQ_WYZDYaJ12cfS0osJwalC1ktkeG5rwfXQkbwnyr6ShCT6YHVvQlww2Z8qBYCIv_BSJdEP_lxEoPm9WrGgy-Ox-wVkV-RpvwV8fhJmReZU2FdwWxNq-VJZbqS7Q0g=s0',
                        ],
                        [
                            'alt' => 'Wilis Harjetri',
                            'label' => 'Wilis Harjetri',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T4HkgPiG4YCcIqxUdf2Cdgtpbr4wOz9JUsciP9m3WQnrV1etmesPtpRqj0b5hL7mkZTe1lESGtw7bb6_BRt4DVtmrdJfIVDM93NrC87wUDj6hlxeXnARLFgG-2X1MBQshm4C3Xebzk6QMOBPVPTuePv6a9ckNV2AQkXKFwVvw534CyuzvVdIzpFj-eE5YUTC16nd15Z9JZYqlmKryotrEJSxjMGJ76huu9kVinZULF4rd8k3C70k75E9lC1fXFzvHbcqpIvfNPzbhpCPddst6GcdG-gv_AwWSk=s0',
                        ],
                        [
                            'alt' => 'Zayyin Al Haura Rahmaniah',
                            'label' => 'Zayyin Al Haura R.',
                            'photo' => 'https://lh3.googleusercontent.com/gg/AATV_T7gwN5TFSqd115cNXzpo4CGtfyiM3ahYCzT2Pf42i8cqymdbPXKcOrCImp08lf_jilL5PwN6PxOE2OvtyayVaLOkjkMhTn863qIC-d875_lrsQ09rUGYM8IXcQH4fQQqR0uWtWj44mrZpJEB6lxCScGeWVCh_yHg19zdLyF4wJptujb8W_QNhNP1frRS-270Jx6DrZCs4Tr1XJsWkOsfcSSvhLTtOtVI0-8rWusb69jHAhETZjdwKpXTKm3qsQ8vZ6xfCBNXYYQo5Rh4WykyA3mHc1gZtcIiQ=s0',
                        ],
                    ],
                ],
            ],
        ];
    }
}
