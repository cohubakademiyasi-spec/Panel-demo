// --------------------- product started--------------------------------------------

export const products = async () => {
    return  GET('/product/index');
};
export const productActives = async () => {
    return  GET('/product/actives');
};
export const productPaginates = async (count, page= 1) => {
    return  GET('/product/paginate/' + count+'?page='+page);
};
export const productOrderBys = async (column, type) => {
    return  GET('/product/orderBy/' + column + '/' + type);
};
export const productShow = async (id) => {
    return  GET('/product/show/'+id);
};
export const productCreate = async (data) => {
    return  POST('/product/create', data );
};
export const productUpdate = async (id, data) => {
    return  POST('/product/update/'+id, data );
};
export const productSearch = async (text) => {
    return  GET('/product/search/' + text );
};
export const productDelete = async (id) => {
    return  GET('/product/delete/'+ id );
};

// --------------------- product finished --------------------------------------------

