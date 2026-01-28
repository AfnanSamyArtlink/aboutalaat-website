/**
 * 
 * @param {html croptit container element} e
 * @param {input hidden field} input
 * @param {image type, example: image/jpeg image/png } type
 * @returns {Boolean}
 */
function getImage(e, input, type = 'image/jpeg')
{
    var imageData = $(e).cropit('export', {
        type: type,
        quality: .9,
    });
    $(input).val(imageData);
    if (imageData)
    {
        //$('#image2').attr('src',imageData);
        return true;
    }
}
