jQuery(function ($) {
  $('button.payerurl_test_api_creds').click(function (event) {
    event.preventDefault();
    const publicKey = $('input#input-public-key')
      .val()
      .replace(/[\s\n\r]+/g, '');

    const secretKey = $('input#input-secret-key')
      .val()
      .replace(/[\s\n\r]+/g, '');

    if (!publicKey || !secretKey) return;

    const url = $(this).data('url');
    const holder = $(this).parent().find('p')[0];

    $.ajax({
      url: url,
      type: 'POST',
      dataType: 'json',
      data: { pub_key: publicKey, secret_key: secretKey },
      beforeSend: () => {
        $(this).button('loading');
      },
      complete: () => {
        $(this).button('reset');
      },
      success: (response) => {
        $(holder).html(
          `<span class="text-success">Both api key and secret key found.</span>`
        );
      },
      error: (xhr, status, error) => {
        $(holder).html(
          `<span class="text-danger">Unable to find those keys, please contact us telegram: <a href="https://t.me/Payerurl" target="_blank" style="color:blue;">Live support (@payerurl)</a></span>`
        );
      },
    });
  });
});
